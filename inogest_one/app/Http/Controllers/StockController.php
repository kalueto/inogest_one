<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Lot;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Lista o inventário atual de produtos baseado nos lotes disponíveis.
     */
    public function index(Request $request)
    {
        $this->resolveCompanyId($request);
        
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        // Construir query de produtos com a soma dos lotes
        $query = Product::query()
            ->withSum(['lots as current_stock'], 'current_quantity')
            ->with(['lots' => function($q) {
                $q->where('current_quantity', '>', 0)->orderBy('expiration_date', 'asc');
            }]);

        // Filtro por nome ou categoria
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Aplicar filtros de status baseados no stock calculado
        // Nota: Filtros de agregação em query builder exigem having ou subqueries
        if ($status === 'out_of_stock') {
            $query->has('lots', '<=', 0); // Simplificação: se não tem lotes, está sem stock
        } elseif ($status === 'low_stock') {
            // Este filtro é mais complexo com withSum, usaremos uma subquery simples
            $query->where(function($q) {
                $q->whereRaw('(SELECT SUM(current_quantity) FROM lots WHERE lots.product_id = products.id) <= products.min_stock');
            });
        } elseif ($status === 'in_stock') {
            $query->has('lots', '>', 0);
        }

        $stock = $query->orderBy('name', 'asc')->paginate(20)->withQueryString();

        // Calcular resumo global para a empresa atual
        // Usamos DB para eficiência
        $companyId = app()->bound('current_company_id') ? app('current_company_id') : null;
        
        $summaryQuery = DB::table('products')
            ->join('lots', 'products.id', '=', 'lots.product_id')
            ->where('lots.current_quantity', '>', 0);

        if ($companyId) {
            $summaryQuery->where('products.company_id', $companyId);
        }

        $summary = [
            'total_products' => (clone $summaryQuery)->distinct('products.id')->count('products.id'),
            'total_items'    => (clone $summaryQuery)->sum('lots.current_quantity'),
            'total_value'    => (clone $summaryQuery)->sum(DB::raw('lots.current_quantity * lots.unit_cost')),
        ];

        return view('stock.index', compact('stock', 'summary'));
    }

    /**
     * Exportar inventário em PDF
     */
    public function exportPdf()
    {
        $companyId = $this->resolveCompanyId(request());
        
        $products = Product::query()->withSum(['lots as current_stock'], 'current_quantity')
            ->whereHas('lots', function($q) {
                $q->where('current_quantity', '>', 0);
            })
            ->orderBy('name', 'asc')
            ->get();
            
        $company = \App\Models\Company::query()->find($companyId);

        // Reutilizar lógica de resumo
        $summaryQuery = DB::table('products')
            ->join('lots', 'products.id', '=', 'lots.product_id')
            ->where('lots.current_quantity', '>', 0);
        
        if ($companyId) {
            $summaryQuery->where('products.company_id', $companyId);
        }

        $summary = [
            'total_products' => $products->count(),
            'total_items'    => (clone $summaryQuery)->sum('lots.current_quantity'),
            'total_value'    => (clone $summaryQuery)->sum(DB::raw('lots.current_quantity * lots.unit_cost')),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'stock.exports.pdf',
            compact('products', 'summary', 'company')
        );

        return $pdf->download('inventario_' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Exportar inventário em Excel
     */
    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\StockExport(request()->all()),
            'inventario_' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
