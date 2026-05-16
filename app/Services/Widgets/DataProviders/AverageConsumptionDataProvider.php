<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class AverageConsumptionDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);
        $weekAgo = now()->subWeek();

        $consumption = StockMovement::where('tenant_id', $tenantId)
            ->where('type', 'exit')
            ->where('created_at', '>=', $weekAgo)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(quantity) as daily_total')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $data = $consumption->map(fn($c) => [
            'date' => $c->date,
            'quantity' => $c->daily_total,
        ])->toArray();

        $avgDaily = $consumption->avg('daily_total') ?? 0;

        return [
            'average_daily' => round($avgDaily, 2),
            'trend' => 'stable',
            'data' => $data,
        ];
    }
}
