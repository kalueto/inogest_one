<?php

namespace App\Http\Controllers;

use App\Models\PurchasePlan;
use App\Models\PurchaseRequest;
use App\Services\PurchasePlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchasePlanController extends Controller
{
    protected $service;

    public function __construct(PurchasePlanService $service)
    {
        $this->service = $service;

        // Apenas gestores podem acessar este módulo (Super Admin tem acesso irrestrito)
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isSuperAdmin() && !Auth::user()->isGestor()) {
                abort(403, 'Apenas gestores de estoque podem acessar planos de compras.');
            }
            return $next($request);
        });
    }

    /**
     * Listagem de planos de compras
     */
    public function index(Request $request)
    {
        $query = PurchasePlan::with(['manager', 'purchaseRequests'])
            ->orderBy('created_at', 'desc');

        // Filtro por status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $plans = $query->paginate(15)->withQueryString();
        $stats = $this->service->getStatistics();

        return view('purchase-plans.index', compact('plans', 'stats'));
    }

    /**
     * Dashboard de consolidação (Inbox de requisições validadas)
     */
    public function dashboard()
    {
        // Requisições validadas disponíveis para consolidação
        $requestsByArea = PurchaseRequest::with(['area', 'user', 'items'])
            ->where('status', PurchaseRequest::STATUS_VALIDADO)
            ->orderBy('area_id')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('area.name');

        // Estatísticas
        $validatedCount = PurchaseRequest::where('status', PurchaseRequest::STATUS_VALIDADO)->count();
        $totalEstimado = PurchaseRequest::where('status', PurchaseRequest::STATUS_VALIDADO)->sum('total_estimado');
        $areaCount = PurchaseRequest::where('status', PurchaseRequest::STATUS_VALIDADO)
            ->distinct('area_id')
            ->count('area_id');
        
        // Saldo em caixa (opcional)
        $cashBalance = \App\Models\CashBox::sum('balance');

        return view('purchase-plans.dashboard', compact(
            'requestsByArea',
            'validatedCount',
            'totalEstimado',
            'areaCount',
            'cashBalance'
        ));
    }

    /**
     * Consolidar requisições selecionadas num plano
     */
    public function consolidate(Request $request)
    {
        $validated = $request->validate([
            'request_ids' => 'required|array|min:1',
            'request_ids.*' => 'required|uuid|exists:purchase_requests,id',
            'data_prevista' => 'nullable|date|after:today',
            'observacoes' => 'nullable|string|max:1000',
        ]);

        try {
            $plan = $this->service->consolidate(
                $validated['request_ids'],
                [
                    'data_prevista' => $validated['data_prevista'] ?? null,
                    'observacoes' => $validated['observacoes'] ?? null,
                ]
            );

            return redirect()
                ->route('purchase-plans.show', $plan)
                ->with('success', 'Plano de compras consolidado com sucesso! Total: ' . 
                    number_format($plan->valor_total_plano, 2, ',', '.') . ' Kz');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Erro ao consolidar: ' . $e->getMessage()]);
        }
    }

    /**
     * Detalhes do plano com relatório completo
     */
    public function show(PurchasePlan $purchasePlan)
    {
        $purchasePlan->load(['manager', 'purchaseRequests.area', 'purchaseRequests.items.product']);

        // Gerar relatório
        $report = $this->service->generateReport($purchasePlan);

        // Comparar com caixa
        $cashComparison = $this->service->compareWithCashBox($purchasePlan);

        return view('purchase-plans.show', compact('purchasePlan', 'report', 'cashComparison'));
    }

    /**
     * Aprovar plano
     */
    public function approve(PurchasePlan $purchasePlan)
    {
        try {
            $this->service->approvePlan($purchasePlan);

            return redirect()
                ->back()
                ->with('success', 'Plano aprovado com sucesso!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Iniciar compras
     */
    public function startPurchasing(PurchasePlan $purchasePlan)
    {
        try {
            $this->service->startPurchasing($purchasePlan);

            return redirect()
                ->back()
                ->with('success', 'Compras iniciadas!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Concluir plano
     */
    public function complete(PurchasePlan $purchasePlan)
    {
        try {
            $this->service->completePlan($purchasePlan);

            return redirect()
                ->back()
                ->with('success', 'Plano concluído!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remover requisição do plano (apenas rascunho)
     */
    public function removeRequest(PurchasePlan $purchasePlan, PurchaseRequest $purchaseRequest)
    {
        try {
            $this->service->removeRequestFromPlan($purchasePlan, $purchaseRequest->id);

            return redirect()
                ->back()
                ->with('success', 'Requisição removida do plano.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Exportar plano para PDF
     */
    public function exportPdf(PurchasePlan $purchasePlan)
    {
        $purchasePlan->load(['manager', 'purchaseRequests.area', 'purchaseRequests.items.product']);
        $report = $this->service->generateReport($purchasePlan);
        $cashComparison = $this->service->compareWithCashBox($purchasePlan);

        // TODO: Implementar geração de PDF com Browsershot
        // Por enquanto, retornar view para impressão

        return view('purchase-plans.pdf', compact('purchasePlan', 'report', 'cashComparison'));
    }

    /**
     * Deletar plano (apenas rascunho)
     */
    public function destroy(PurchasePlan $purchasePlan)
    {
        if (!$purchasePlan->isRascunho()) {
            abort(403, 'Apenas planos em rascunho podem ser deletados.');
        }

        // Voltar requisições para status validado
        foreach ($purchasePlan->purchaseRequests as $request) {
            $request->update(['status' => PurchaseRequest::STATUS_VALIDADO]);
        }

        $purchasePlan->delete();

        return redirect()
            ->route('purchase-plans.index')
            ->with('success', 'Plano removido. Requisições voltaram para status validado.');
    }
}
