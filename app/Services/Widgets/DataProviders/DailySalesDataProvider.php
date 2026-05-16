<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DailySalesDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);
        $today = now()->toDateString();

        $sales = Sale::where('tenant_id', $tenantId)
            ->whereDate('created_at', $today)
            ->select(
                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('AVG(total_amount) as avg_ticket')
            )
            ->first();

        return [
            'total_sales' => $sales?->total_sales ?? 0,
            'total_revenue' => $this->formatCurrency($sales?->total_revenue ?? 0),
            'avg_ticket' => $this->formatCurrency($sales?->avg_ticket ?? 0),
            'status' => $sales?->total_sales > 0 ? 'active' : 'idle',
        ];
    }
}
