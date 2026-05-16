<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Lot;
use App\Services\StockService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    use ResolvesCompanyContext;

    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Listagem Principal (Dashboard de Inventário / Controlo de Estoque)
     */
    public function index(Request $request)
    {
        $this->resolveCompanyId($request);
        
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $query = Product::query()->withSum(['lots as current_stock'], 'current_quantity')
            ->with(['lots' => fn($q) => $q->where('current_quantity', '>', 0)])
            ->orderBy('name');

        // Filtro de pesquisa por nome ou categoria
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filtro por status baseado no stock
        if ($status === 'out_of_stock') {
            $query->whereDoesntHave('lots', fn($q) => $q->where('current_quantity', '>', 0));
        } elseif ($status === 'low_stock') {
            $query->whereHas('lots', fn($q) => $q->where('current_quantity', '>', 0))
                  ->whereRaw('(SELECT SUM(current_quantity) FROM lots WHERE lots.product_id = products.id) <= products.min_stock');
        } elseif ($status === 'in_stock') {
            $query->whereHas('lots', fn($q) => $q->where('current_quantity', '>', 0))
                  ->whereRaw('(SELECT SUM(current_quantity) FROM lots WHERE lots.product_id = products.id) > products.min_stock');
        }

        $products = $query->paginate(20)->withQueryString();

        // KPIs globais da empresa
        $companyId = app()->bound('current_company_id') ? app('current_company_id') : null;

        $kpiQuery = DB::table('products')
            ->join('lots', 'products.id', '=', 'lots.product_id')
            ->where('lots.current_quantity', '>', 0);

        if ($companyId) {
            $kpiQuery->where('products.company_id', $companyId);
        }

        $summary = [
            'total_products' => (clone $kpiQuery)->distinct()->count('products.id'),
            'total_items'    => (clone $kpiQuery)->sum('lots.current_quantity'),
            'total_value'    => (clone $kpiQuery)->sum(DB::raw('lots.current_quantity * lots.unit_cost')),
        ];

        return view('products.index', compact('products', 'summary'));
    }

    /**
     * Criar novo Produto no catálogo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'name'       => 'required|string|max:255',
            'category'   => 'nullable|string|max:255',
            'unit'       => 'required|string|max:10',
            'min_stock'  => 'required|numeric|min:0',
            'barcode'    => 'nullable|string|unique:products',
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        $companyId = $request->input('company_id')
            ?? session('selected_company_id')
            ?? (app()->bound('current_company_id') ? app('current_company_id') : null)
            ?? Auth::user()?->company_id;

        if (empty($companyId)) {
            return redirect()->back()->withErrors(['error' => 'Super Admin: operação exige seleção de Empresa.'])->withInput();
        }

        $this->setCompanyContext($companyId);

        $validated['company_id'] = $companyId;
        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produto registado no Inogest com sucesso!');
    }

    /**
     * Processar Saída de Mercadoria
     */
    public function withdraw(Request $request, Product $product)
    {
        $request->validate([
            'quantity'  => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
        ]);

        if (!app()->bound('current_company_id')) {
            $this->setCompanyContext($product->company_id);
        }

        try {
            $this->stockService->removeStock(
                $product->id,
                $request->quantity,
                $request->reference ?? 'Saída Manual via Inventário',
                Auth::id() ?? 1
            );

            return redirect()->back()->with('success', "Saída de {$request->quantity} {$product->unit} registada com sucesso.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro na operação: ' . $e->getMessage());
        }
    }

    /**
     * Carregar formulário de edição (opcional, se usar modal ou página separada)
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Atualizar dados do produto
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'category'   => 'nullable|string|max:255',
            'unit'       => 'required|string|max:10',
            'min_stock'  => 'required|numeric|min:0',
            'barcode'    => 'nullable|string|unique:products,barcode,' . $product->id,
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remover produto do catálogo
     */
    public function destroy(Product $product)
    {
        // Verificar se tem estoque antes de apagar (opcional, regra de negócio)
        if ($product->lots()->where('current_quantity', '>', 0)->exists()) {
            return redirect()->back()->with('error', 'Não é possível apagar um produto com estoque ativo.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produto removido com sucesso!');
    }
}
