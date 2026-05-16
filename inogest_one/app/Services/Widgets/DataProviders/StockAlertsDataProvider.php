<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\StockLevel;

class StockAlertsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);
        
        $criticalStock = StockLevel::where('tenant_id', $tenantId)
            ->where('quantity', '<=', \DB::raw('minimum_level'))
            ->with('product', 'area')
            ->limit(5)
            ->get();

        $alerts = $criticalStock->map(fn($stock) => [
            'product_name' => $stock->product?->name,
            'area_name' => $stock->area?->name,
            'quantity' => $stock->quantity,
            'minimum_level' => $stock->minimum_level,
            'status' => $stock->quantity === 0 ? 'rupture' : 'critical',
        ])->toArray();

        return [
            'total_alerts' => count($alerts),
            'ruptures' => count(array_filter($alerts, fn($a) => $a['status'] === 'rupture')),
            'alerts' => $alerts,
        ];
    }
}
