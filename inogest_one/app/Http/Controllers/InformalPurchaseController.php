<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Movement;
use App\Services\InformalPurchaseService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Exception;

class InformalPurchaseController extends Controller
{
    use ResolvesCompanyContext;

    protected $purchaseService;

    public function __construct(InformalPurchaseService $purchaseService)
    {
        $this->middleware(['auth', 'verified']);
        $this->purchaseService = $purchaseService;
    }

    /**
     * Exibir formulário de nova compra informal.
     */
    public function create(Request $request)
    {
        $products = Product::orderBy('name')->get();
        
        $categories = [
            'Cozinha' => 'Cozinha',
            'Bar' => 'Bar',
            'Pastelaria' => 'Pastelaria',
            'Padaria' => 'Padaria',
            'Serviços Gerais' => 'Serviços Gerais',
            'Frete e Táxi' => 'Frete e Táxi',
            'Outros' => 'Outros'
        ];

        return view('informal-purchases.create', compact('products', 'categories'));
    }

    /**
     * Processar a compra informal.
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'supplier' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:20',
            'unit_price' => 'required|numeric|min:0',
            'expiration_date' => 'nullable|date',
            'min_stock' => 'nullable|numeric|min:0',
            'lot_code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            $this->purchaseService->registerPurchase($validated, $companyId);

            return redirect()->route('cash-boxes.index')
                ->with('success', 'Compra informal registada e stock atualizado com sucesso!');

        } catch (Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Lista de compras informais (pode ser integrada no index do CashBox ou separada).
     */
    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $purchases = Movement::where('company_id', $companyId)
            ->whereNull('lot_id') // Ou lógica baseada na referência
            ->where('reference', 'like', 'Compra Informal%')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('informal-purchases.index', compact('purchases'));
    }
}
