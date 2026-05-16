<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\ProductionAudit;
use Illuminate\Support\Facades\DB;

class ProductionDailyDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);
        $today = now()->toDateString();

        $production = ProductionAudit::where('tenant_id', $tenantId)
            ->whereDate('created_at', $today)
            ->select(
                DB::raw('COUNT(*) as total_batches'),
                DB::raw('SUM(quantity_produced) as total_quantity'),
                DB::raw('AVG(yield_percentage) as avg_yield')
            )
            ->first();

        return [
            'total_batches' => $production?->total_batches ?? 0,
            'total_quantity' => $production?->total_quantity ?? 0,
            'avg_yield' => $this->formatPercentage($production?->avg_yield ?? 0),
            'status' => $production?->total_batches > 0 ? 'active' : 'idle',
        ];
    }
}
