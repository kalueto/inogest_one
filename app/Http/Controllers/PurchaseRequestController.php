<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Area;
use App\Models\Product;
use App\Services\PurchaseRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseRequestController extends Controller
{
    /** @var PurchaseRequestService */
    protected $service;

    public function __construct(PurchaseRequestService $service)
    {
        $this->service = $service;
    }

    /**
     * Listagem de requisições (Chefe de Área vê apenas suas, Gestor vê todas)
     */
    public function index(Request $request)
    {
        $query = PurchaseRequest::with(['area', 'user', 'items'])
            ->orderBy('created_at', 'desc');

        // Filtro por status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filtro por área
        if ($request->area_id) {
            $query->where('area_id', $request->area_id);
        }

        // Se não for gestor/admin, mostrar apenas requisições da própria área
        if (!Auth::user()->isGestor()) {
            $userArea = Auth::user()->area_id;
            if ($userArea) {
                $query->where('area_id', $userArea);
            }
        }

        $requests = $query->paginate(15)->withQueryString();
        $areas = Area::query()->where('is_active', true)->orderBy('name')->get();
        $stats = $this->service->getStatistics();

        return view('purchase-requests.index', compact('requests', 'areas', 'stats'));
    }

    /**
     * Formulário de criação (Chefe de Área)
     */
    public function create()
    {
        // Verificar se usuário tem área associada (Super Admin ignora esta trava)
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->area_id) {
            return redirect()->back()->withErrors([
                'error' => 'Você precisa estar associado a uma área para criar requisições.'
            ]);
        }

        $products = Product::query()->where('is_active', true)
            ->orderBy('name')
            ->get();

        $areas = Area::query()->where('is_active', true)->orderBy('name')->get();
        $userArea = Auth::user()->area;

        return view('purchase-requests.create', compact('products', 'areas', 'userArea'));
    }

    /**
     * Salvar nova requisição
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|uuid|exists:areas,id',
            'observacoes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|uuid|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.notes' => 'nullable|string|max:255',
        ]);

        try {
            $purchaseRequest = $this->service->createRequest($validated);

            return redirect()
                ->route('purchase-requests.show', $purchaseRequest)
                ->with('success', 'Requisição criada com sucesso! Total estimado: ' . 
                    number_format($purchaseRequest->total_estimado, 2, ',', '.') . ' Kz');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Erro ao criar requisição: ' . $e->getMessage()]);
        }
    }

    /**
     * Detalhes da requisição
     */
    public function show(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load(['area', 'user', 'items.product']);

        return view('purchase-requests.show', compact('purchaseRequest'));
    }

    /**
     * Validar requisição (Gestor de Estoque)
     */
    public function validateRequest(PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->isGestor()) {
            abort(403, 'Apenas gestores podem validar requisições.');
        }

        try {
            $this->service->validateRequest($purchaseRequest);

            return redirect()
                ->back()
                ->with('success', 'Requisição validada com sucesso!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Rejeitar requisição (Gestor de Estoque)
     */
    public function reject(Request $request, PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->isGestor()) {
            abort(403, 'Apenas gestores podem rejeitar requisições.');
        }

        $validated = $request->validate([
            'motivo' => 'required|string|min:10|max:500',
        ]);

        try {
            $this->service->rejectRequest($purchaseRequest, $validated['motivo']);

            return redirect()
                ->back()
                ->with('success', 'Requisição rejeitada.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Ajustar quantidade de item (Gestor de Estoque)
     */
    public function adjustItem(Request $request, PurchaseRequestItem $item)
    {
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->isGestor()) {
            abort(403, 'Apenas gestores podem ajustar quantidades.');
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.01',
        ]);

        try {
            $this->service->adjustItemQuantity($item, $validated['quantity']);

            return redirect()
                ->back()
                ->with('success', 'Quantidade ajustada com sucesso!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * API: Obter último preço de um produto
     */
    public function getLastPrice(Request $request)
    {
        $productId = $request->input('product_id');

        if (!$productId) {
            return response()->json(['error' => 'product_id é obrigatório'], 400);
        }

        $lastPrice = $this->service->getLastPrice($productId);

        return response()->json([
            'product_id' => $productId,
            'last_price' => $lastPrice,
            'formatted' => number_format($lastPrice, 2, ',', '.') . ' Kz',
        ]);
    }

    /**
     * Deletar requisição (apenas se pendente e for o criador)
     */
    public function destroy(PurchaseRequest $purchaseRequest)
    {
        // Apenas o criador pode deletar, e apenas se estiver pendente
        if ($purchaseRequest->user_id !== Auth::id() || !$purchaseRequest->isPendente()) {
            abort(403, 'Você não pode deletar esta requisição.');
        }

        $purchaseRequest->delete();

        return redirect()
            ->route('purchase-requests.index')
            ->with('success', 'Requisição removida com sucesso.');
    }
}
