<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class TopProductsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $topProducts = SaleItem::whereHas('sale', fn($q) => $q->where('tenant_id', $tenantId))
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('product')
            ->get();

        $products = $topProducts->map(fn($item) => [
            'name' => $item->product?->name,
            'quantity' => $item->total_qty,
        ])->toArray();

        return [
            'total_products' => count($products),
            'products' => $products,
        ];
    }
}
