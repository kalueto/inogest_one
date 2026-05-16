<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Balance;

class CashFlowDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $balances = Balance::where('tenant_id', $tenantId)
            ->where('type', 'cash')
            ->get();

        $totalCash = $balances->sum('amount');
        $bankBalance = Balance::where('tenant_id', $tenantId)
            ->where('type', 'bank')
            ->sum('amount');

        return [
            'cash_balance' => $this->formatCurrency($totalCash),
            'bank_balance' => $this->formatCurrency($bankBalance),
            'total_balance' => $this->formatCurrency($totalCash + $bankBalance),
            'status' => $totalCash > 0 ? 'healthy' : 'critical',
        ];
    }
}
