<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Transaction;

class RecentExpensesDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $expenses = Transaction::where('tenant_id', $tenantId)
            ->where('type', 'expense')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $transactions = $expenses->map(fn($tx) => [
            'description' => $tx->description,
            'amount' => $this->formatCurrency($tx->amount),
            'category' => $tx->category,
            'date' => $tx->created_at->format('d/m/Y H:i'),
        ])->toArray();

        return [
            'total_recent' => count($transactions),
            'total_amount' => $this->formatCurrency($expenses->sum('amount')),
            'transactions' => $transactions,
        ];
    }
}
