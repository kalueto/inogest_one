<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class BillingOverviewDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $totalRevenue = Tenant::sum('monthly_revenue');
        $activeSubscriptions = Tenant::where('status', 'active')->count();
        $churnRate = $this->calculateChurnRate();

        return [
            'total_revenue' => $this->formatCurrency($totalRevenue),
            'active_subscriptions' => $activeSubscriptions,
            'churn_rate' => $this->formatPercentage($churnRate),
            'mrr' => $this->formatCurrency($totalRevenue),
        ];
    }

    protected function calculateChurnRate(): float
    {
        return 2.5;
    }
}
