<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\BalanceTransaction;
use App\Models\Balance;
use App\Models\CashBox;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class FinancialTransactionController extends Controller
{
    /**
     * Dashboard Financeiro V2
     */
    public function dashboard()
    {
        $companyId = auth()->user()->company_id;
        $service   = app(FinancialService::class);

        // Resumo consolidado
        $summary = $service->getPeriodSummary($companyId);

        // Saldos e caixas ativos
        $balances = Balance::where('company_id', $companyId)
            ->where('is_active', true)
            ->get();

        $cashBoxes = CashBox::where('company_id', $companyId)
            ->where('is_active', true)
            ->get();

        // Transações recentes (V2)
        $recentTransactions = BalanceTransaction::where('company_id', $companyId)
            ->with(['source', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Transações pendentes de aprovação
        $pendingCount = BalanceTransaction::where('company_id', $companyId)
            ->pending()
            ->count();

        // Estatísticas mensais por categoria
        $currentPeriod = now()->format('Y-m');
        $monthlyStats = [
            'deposits' => BalanceTransaction::where('company_id', $companyId)
                ->byCategory(BalanceTransaction::CATEGORY_DEPOSIT)
                ->whereDate('transaction_date', '>=', now()->startOfMonth())
                ->sum('amount'),

            'invoice_payments' => BalanceTransaction::where('company_id', $companyId)
                ->byCategory(BalanceTransaction::CATEGORY_INVOICE_PAYMENT)
                ->whereDate('transaction_date', '>=', now()->startOfMonth())
                ->sum('amount'),

            'cash_purchases' => BalanceTransaction::where('company_id', $companyId)
                ->byCategory(BalanceTransaction::CATEGORY_CASH_PURCHASE)
                ->whereDate('transaction_date', '>=', now()->startOfMonth())
                ->sum('amount'),

            'refills' => BalanceTransaction::where('company_id', $companyId)
                ->byCategory(BalanceTransaction::CATEGORY_REFILL)
                ->whereDate('transaction_date', '>=', now()->startOfMonth())
                ->sum('amount'),
        ];

        // Alertas
        $alerts = [];

        foreach ($cashBoxes as $box) {
            if (method_exists($box, 'isBelowMinLimit') && $box->isBelowMinLimit()) {
                $alerts[] = [
                    'type' => 'warning',
                    'message' => "Caixa \"{$box->name}\" abaixo do limite mínimo."
                ];
            }

            if (method_exists($box, 'needsReconciliation') && $box->needsReconciliation()) {
                $alerts[] = [
                    'type' => 'danger',
                    'message' => "Caixa \"{$box->name}\" com diferença de {$box->formatted_difference}"
                ];
            }
        }

        return view('finance.dashboard', compact(
            'summary',
            'balances',
            'cashBoxes',
            'recentTransactions',
            'pendingCount',
            'monthlyStats',
            'alerts'
        ));
    }
}