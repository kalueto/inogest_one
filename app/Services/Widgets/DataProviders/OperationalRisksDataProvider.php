<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\StockLevel;
use App\Models\Supplier;

class OperationalRisksDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $risks = [];

        $ruptures = StockLevel::where('tenant_id', $tenantId)
            ->where('quantity', 0)
            ->count();

        if ($ruptures > 0) {
            $risks[] = [
                'level' => 'critical',
                'title' => 'Stock Ruptures',
                'description' => "{$ruptures} products out of stock",
                'action' => 'Review stock levels',
            ];
        }

        $delayedSuppliers = Supplier::where('tenant_id', $tenantId)
            ->where('status', 'delayed')
            ->count();

        if ($delayedSuppliers > 0) {
            $risks[] = [
                'level' => 'high',
                'title' => 'Supplier Delays',
                'description' => "{$delayedSuppliers} suppliers with delivery delays",
                'action' => 'Contact suppliers',
            ];
        }

        return [
            'total_risks' => count($risks),
            'critical_count' => count(array_filter($risks, fn($r) => $r['level'] === 'critical')),
            'risks' => $risks,
        ];
    }
}
