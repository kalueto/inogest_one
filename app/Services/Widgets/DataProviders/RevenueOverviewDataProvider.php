<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Sale;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class RevenueOverviewDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $revenue = Sale::where('tenant_id', $tenantId)
            ->select(DB::raw('SUM(total_amount) as total'))
            ->first();

        $expenses = Transaction::where('tenant_id', $tenantId)
            ->where('type', 'expense')
            ->select(DB::raw('SUM(amount) as total'))
            ->first();

        $totalRevenue = $revenue?->total ?? 0;
        $totalExpenses = $expenses?->total ?? 0;
        $margin = $totalRevenue > 0 ? (($totalRevenue - $totalExpenses) / $totalRevenue) * 100 : 0;

        return [
            'total_revenue' => $this->formatCurrency($totalRevenue),
            'total_expenses' => $this->formatCurrency($totalExpenses),
            'net_profit' => $this->formatCurrency($totalRevenue - $totalExpenses),
            'margin_percentage' => $this->formatPercentage($margin),
            'status' => $margin > 20 ? 'healthy' : 'warning',
        ];
    }
}
