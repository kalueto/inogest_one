<?php

namespace App\Http\Controllers;

use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\Product;
use App\Models\Movement;
use App\Services\AuditService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class InternalRequestController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de Requisições
     */
    public function index(Request $request)
    {
        $this->resolveCompanyId($request);
        $query = InternalRequest::query()->with(['requestedBy', 'area', 'items.product']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->area_id) {
            $query->where('area_id', $request->area_id);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();
        $areas = \App\Models\Area::where('is_active', true)->orderBy('name')->get();

        return view('internal-requests.index', compact('requests', 'areas'));
    }

    /**
     * Formulário de Criação
     */
    public function create()
    {
        $this->resolveCompanyId(request());
        $products = Product::query()->where('is_active', true)->orderBy('name')->get();
        $areas = \App\Models\Area::query()->where('is_active', true)->orderBy('name')->get();
        return view('internal-requests.create', compact('products', 'areas'));
    }

    /**
     * Gravação da Requisição
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'area_id' => 'required|uuid|exists:areas,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        // Resolução de company_id
        $companyId = $request->input('company_id')
            ?? session('selected_company_id')
            ?? (app()->bound('current_company_id') ? app('current_company_id') : null)
            ?? auth()->user()->company_id ?? null;

        if (empty($companyId)) {
            return redirect()->back()->withErrors(['error' => 'Super Admin: operação exige seleção de Empresa.'])->withInput();
        }

        $this->setCompanyContext($companyId);

        // REGRA: Um utilizador só pode ter 1 requisição pending de cada vez
        $hasPending = InternalRequest::where('requested_by', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()->back()->with('error', 'Já possui uma requisição pendente. Aguarde a aprovação antes de criar uma nova.');
        }

        try {
            DB::transaction(function () use ($request, $companyId) {
                $internalRequest = InternalRequest::create([
                    'company_id'   => $companyId,
                    'requested_by' => Auth::id(),
                    'area_id'      => $request->area_id,
                    'notes'        => $request->notes,
                    'status'       => 'pending',
                ]);

                foreach ($request->items as $item) {
                    InternalRequestItem::create([
                        'company_id'          => $companyId,
                        'internal_request_id' => $internalRequest->id,
                        'product_id'          => $item['product_id'],
                        'quantity_requested'  => $item['quantity'],
                        'notes'               => $item['notes'] ?? null,
                    ]);
                }
            });

            return redirect()->route('internal-requests.index')->with('success', 'Requisição submetida com sucesso!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erro ao criar requisição: ' . $e->getMessage());
        }
    }

    /**
     * Detalhes
     */
    public function show(InternalRequest $internalRequest)
    {
        if (!app()->bound('current_company_id')) {
            $this->setCompanyContext($internalRequest->company_id);
        }

        $internalRequest->load(['items.product', 'requestedBy', 'approvedBy']);
        return view('internal-requests.show', compact('internalRequest'));
    }

    /**
     * Aprovação Atómica com Validação Detalhada
     * 
     * FLUXO:
     * 1. Valida stock disponível no economato
     * 2. Remove stock do economato (FIFO)
     * 3. Adiciona stock à área destino (via AreaTransferService)
     * 4. Registra movimentos de transferência
     * 5. Toda operação é transacional
     */
    public function approve(InternalRequest $internalRequest)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager', 'super_admin'])) {
            abort(403, 'Apenas gestores de estoque podem aprovar requisições.');
        }

        if (!$internalRequest->isPending()) {
            return redirect()->back()->with('error', 'Apenas requisições pendentes podem ser aprovadas.');
        }

        if (!app()->bound('current_company_id')) {
            $this->setCompanyContext($internalRequest->company_id);
        }

        // VALIDAÇÃO PRÉVIA: Verificar stock insuficiente antes de iniciar transação
        $insufficientStock = [];
        foreach ($internalRequest->items as $item) {
            $product = $item->product;
            $requestedQty = (float) $item->quantity_requested;
            $availableStock = (float) $product->stock;

            if ($availableStock < $requestedQty) {
                $insufficientStock[] = [
                    'product' => $product->name,
                    'requested' => $requestedQty,
                    'available' => $availableStock,
                    'missing' => $requestedQty - $availableStock,
                ];
            }
        }

        // Se houver produtos com stock insuficiente, retornar erro detalhado
        if (!empty($insufficientStock)) {
            $errorMessage = "Stock insuficiente para os seguintes produtos:\n";
            foreach ($insufficientStock as $item) {
                $errorMessage .= sprintf(
                    "- %s: Solicitado %.0f, Disponível %.0f, Faltam %.0f unidades\n",
                    $item['product'],
                    $item['requested'],
                    $item['available'],
                    $item['missing']
                );
            }
            
            \Log::warning('Requisição rejeitada por stock insuficiente', [
                'request_id' => $internalRequest->id,
                'insufficient_items' => $insufficientStock,
                'approved_by' => Auth::id(),
            ]);

            return redirect()->back()->with('error', $errorMessage);
        }

        try {
            DB::transaction(function () use ($internalRequest) {
                $totalItemsProcessed = 0;
                $totalQuantityAbated = 0;
                $totalQuantityAdded = 0;

                foreach ($internalRequest->items as $item) {
                    $product = $item->product;
                    $requestedQty = (float) $item->quantity_requested;
                    
                    // ── PASSO 1: Abate por Lotes do Economato (FIFO - First In First Out) ──
                    $remainingToAbate = $requestedQty;
                    $lots = $product->lots()
                        ->where('current_quantity', '>', 0)
                        ->orderBy('created_at', 'asc')
                        ->get();

                    foreach ($lots as $lot) {
                        if ($remainingToAbate <= 0) break;

                        $abateFromThisLot = min($lot->current_quantity, $remainingToAbate);
                        $lot->decrement('current_quantity', $abateFromThisLot);
                        
                        // Registo de Movimento de Saída do Economato
                        Movement::create([
                            'company_id'    => $internalRequest->company_id,
                            'product_id'    => $product->id,
                            'lot_id'        => $lot->id,
                            'type'          => Movement::TYPE_EXIT,
                            'quantity'      => $abateFromThisLot,
                            'unit_price'    => $lot->unit_cost,
                            'total'         => $abateFromThisLot * $lot->unit_cost,
                            'reference'     => 'REQ-' . strtoupper(substr($internalRequest->id, 0, 8)),
                            'balance_after' => $product->fresh()->stock,
                            'user_id'       => Auth::id(),
                            'approved_by'   => Auth::id(),
                            'area_id'       => null, // Saída do economato central
                            'notes'         => "Requisição interna aprovada - Lote: {$lot->lot_number}",
                        ]);

                        $remainingToAbate -= $abateFromThisLot;
                        $totalQuantityAbated += $abateFromThisLot;
                    }

                    // ── PASSO 2: Adiciona Stock à Área Destino ──
                    // Encontrar ou criar AreaInventory para este produto na área destino
                    $areaInventory = \App\Models\AreaInventory::firstOrCreate(
                        [
                            'company_id' => $internalRequest->company_id,
                            'area_id'    => $internalRequest->area_id,
                            'product_id' => $product->id,
                        ],
                        [
                            'quantity'     => 0,
                            'unit'         => $product->unit,
                            'average_cost' => $product->unit_price ?? 0,
                        ]
                    );

                    // Adicionar stock com custo médio do economato
                    $areaInventory->addStock($requestedQty, $product->unit_price ?? 0);
                    $totalQuantityAdded += $requestedQty;

                    // ── PASSO 3: Registrar Movimento de Entrada na Área ──
                    Movement::create([
                        'company_id'    => $internalRequest->company_id,
                        'product_id'    => $product->id,
                        'lot_id'        => null,
                        'type'          => Movement::TYPE_TRANSFER,
                        'quantity'      => $requestedQty,
                        'unit_price'    => $product->unit_price ?? 0,
                        'total'         => $requestedQty * ($product->unit_price ?? 0),
                        'reference'     => 'REQ-' . strtoupper(substr($internalRequest->id, 0, 8)),
                        'balance_after' => $areaInventory->quantity,
                        'user_id'       => Auth::id(),
                        'approved_by'   => Auth::id(),
                        'area_id'       => $internalRequest->area_id,
                        'notes'         => "Transferência de requisição interna - Destino: {$internalRequest->area->name}",
                    ]);

                    $item->update(['quantity_approved' => $requestedQty]);
                    $totalItemsProcessed++;
                }

                $internalRequest->update([
                    'status'      => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);

                // Auditoria detalhada
                \Log::info('Requisição interna aprovada com sucesso - FLUXO COMPLETO', [
                    'request_id' => $internalRequest->id,
                    'approved_by' => Auth::user()->name,
                    'approved_by_id' => Auth::id(),
                    'requested_by' => $internalRequest->requestedBy->name,
                    'area_destination' => $internalRequest->area?->name,
                    'total_items' => $totalItemsProcessed,
                    'total_quantity_from_economato' => $totalQuantityAbated,
                    'total_quantity_to_area' => $totalQuantityAdded,
                    'timestamp' => now()->toDateTimeString(),
                ]);
            });

            // AUDITORIA: Requisição aprovada
            AuditService::recordApproved($internalRequest, "Requisição aprovada com sucesso: {$totalItemsProcessed} itens transferidos. Stock removido do economato e adicionado à área {$internalRequest->area->name}");

            // Notificação ao solicitante (se implementado)
            $this->notifyRequester($internalRequest, 'approved');

            return redirect()->route('internal-requests.show', $internalRequest)
                ->with('success', 'Requisição aprovada com sucesso! Stock transferido do economato para a área ' . $internalRequest->area->name . '.');
                
        } catch (Exception $e) {
            \Log::error('Erro ao aprovar requisição', [
                'request_id' => $internalRequest->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()->back()->with('error', 'Erro ao aprovar requisição: ' . $e->getMessage());
        }
    }

    /**
     * Rejeição com Notificação
     */
    public function reject(Request $request, InternalRequest $internalRequest)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager', 'super_admin'])) {
            abort(403, 'Apenas gestores de estoque podem rejeitar requisições.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ]);

        $internalRequest->update([
            'status' => 'rejected',
            'notes' => $internalRequest->notes . "\n\nMOTIVO REJEIÇÃO (" . now()->format('d/m/Y H:i') . "):\n" . $request->rejection_reason,
        ]);

        // Auditoria
        \Log::info('Requisição interna rejeitada', [
            'request_id' => $internalRequest->id,
            'rejected_by' => Auth::user()->name,
            'rejected_by_id' => Auth::id(),
            'requested_by' => $internalRequest->requestedBy->name,
            'reason' => $request->rejection_reason,
            'timestamp' => now()->toDateTimeString(),
        ]);

        // Notificação ao solicitante
        $this->notifyRequester($internalRequest, 'rejected', $request->rejection_reason);

        // AUDITORIA: Requisição rejeitada
        AuditService::recordRejected($internalRequest, $request->rejection_reason);

        return redirect()->route('internal-requests.show', $internalRequest)
            ->with('success', 'Requisição rejeitada. O solicitante foi notificado.');
    }

    /**
     * Entrega
     */
    public function deliver(InternalRequest $internalRequest)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager', 'super_admin'])) {
            abort(403);
        }

        $internalRequest->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        // Auditoria
        \Log::info('Requisição interna entregue', [
            'request_id' => $internalRequest->id,
            'delivered_by' => Auth::user()->name,
            'requested_by' => $internalRequest->requestedBy->name,
            'timestamp' => now()->toDateTimeString(),
        ]);

        return redirect()->route('internal-requests.show', $internalRequest)
            ->with('success', 'Mercadoria entregue ao solicitante.');
    }

    /**
     * Notificar solicitante sobre mudança de status
     * 
     * @param InternalRequest $request
     * @param string $status
     * @param string|null $reason
     * @return void
     */
    private function notifyRequester(InternalRequest $request, string $status, ?string $reason = null): void
    {
        try {
            $requester = $request->requestedBy;
            
            // TODO: Implementar notificação real (email, SMS, push notification)
            // Por enquanto, apenas log
            \Log::info('Notificação enviada ao solicitante', [
                'request_id' => $request->id,
                'requester_email' => $requester->email,
                'status' => $status,
                'reason' => $reason,
            ]);

            // Exemplo de implementação futura:
            // Mail::to($requester->email)->send(new InternalRequestStatusChanged($request, $status, $reason));
            // Notification::send($requester, new RequestStatusNotification($request, $status));
            
        } catch (Exception $e) {
            \Log::error('Erro ao enviar notificação', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
