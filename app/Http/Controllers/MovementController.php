<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovementController extends Controller
{
    /**
     * Lista o histórico completo de movimentos com filtros avançados
     */
    public function index(Request $request)
    {
        $query = Movement::with(['product', 'user']);

        // 1. Filtro Rápido por Tipo
        $query->when($request->type, function ($q, $type) {
            return $q->where('type', $type);
        });

        // 2. Filtros Avançados
        $query->when($request->product_id, function ($q, $productId) {
            return $q->where('product_id', $productId);
        });

        $query->when($request->reference, function ($q, $reference) {
            return $q->where('reference', 'like', '%' . $reference . '%');
        });

        $query->when($request->date_from, function ($q, $dateFrom) {
            return $q->whereDate('created_at', '>=', $dateFrom);
        });

        $query->when($request->date_to, function ($q, $dateTo) {
            return $q->whereDate('created_at', '<=', $dateTo);
        });

        // Paginação
        $movements = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        // Dados para os Filtros
        $products = Product::orderBy('name')->get();

        // Resumo Estatístico (Eager Loading para o período filtrado)
        $statsQuery = Movement::query();
        if ($request->date_from) $statsQuery->whereDate('created_at', '>=', $request->date_from);
        if ($request->date_to) $statsQuery->whereDate('created_at', '<=', $request->date_to);

        $stats = [
            'total_in' => (clone $statsQuery)->where('type', 'entrada')->sum('quantity'),
            'total_out' => (clone $statsQuery)->where('type', 'saida')->sum('quantity'),
            'value_in' => (clone $statsQuery)->where('type', 'entrada')->sum('total'),
            'value_out' => (clone $statsQuery)->where('type', 'saida')->sum('total'),
            'distinct_products' => (clone $statsQuery)->distinct('product_id')->count('product_id'),
            'total_count' => $movements->total(),
        ];

        return view('movements.index', compact('movements', 'products', 'stats'));
    }
}