@php
    $label = match($kpi) {
        'total_stock_value', 'global_stock_value' => 'Valor Total em Stock',
        'items_below_minimum' => 'Produtos Abaixo do Mínimo',
        'pending_requisitions_count' => 'Requisições Pendentes',
        'current_cash_balance' => 'Saldo Actual em Caixa',
        'monthly_revenue' => 'Receita Mensal',
        'total_revenue_ytd' => 'Receita Total (YTD)',
        'ebitda_margin' => 'Margem EBITDA',
        'monthly_expenses' => 'Despesas Mensais',
        'total_sales_today' => 'Vendas de Hoje',
        'average_ticket' => 'Ticket Médio',
        'active_users_count' => 'Utilizadores Activos',
        default => str_replace('_', ' ', ucfirst($kpi))
    };

    $value = match($kpi) {
        'total_stock_value', 'global_stock_value' => number_format($dashboardData['inventory']['total_value'] ?? 0, 2) . ' Kz',
        'items_below_minimum' => $dashboardData['inventory']['stock_alerts'] ?? 0,
        'pending_requisitions_count' => $dashboardData['procurement']['pending_internal_requests'] ?? 0,
        'current_cash_balance' => number_format($dashboardData['finance']['latest_balance'] ?? 0, 2) . ' Kz',
        'monthly_revenue' => number_format($dashboardData['finance']['monthly_revenue'] ?? 0, 2) . ' Kz',
        'total_revenue_ytd' => number_format($dashboardData['finance']['total_revenue_ytd'] ?? 0, 2) . ' Kz',
        'ebitda_margin' => number_format($dashboardData['finance']['ebitda_margin'] ?? 0, 1) . '%',
        'total_sales_today' => number_format($dashboardData['sales']['total_today'] ?? 0, 2) . ' Kz',
        'active_users_count' => $dashboardData['users']['active_count'] ?? 0,
        default => '0'
    };

    $icon = match($kpi) {
        'total_stock_value', 'global_stock_value', 'items_below_minimum' => 'package',
        'pending_requisitions_count' => 'clipboard-list',
        'current_cash_balance', 'monthly_revenue', 'total_revenue_ytd', 'monthly_expenses' => 'wallet',
        'ebitda_margin' => 'pie-chart',
        'total_sales_today', 'average_ticket' => 'trending-up',
        'active_users_count' => 'users',
        default => 'activity'
    };

    $color = match($kpi) {
        'items_below_minimum' => 'text-rose-500 bg-rose-50 dark:bg-rose-900/20',
        'pending_requisitions_count' => 'text-amber-500 bg-amber-50 dark:bg-amber-900/20',
        'monthly_revenue', 'total_revenue_ytd' => 'text-emerald-500 bg-emerald-50 dark:bg-emerald-900/20',
        'ebitda_margin' => 'text-purple-500 bg-purple-50 dark:bg-purple-900/20',
        default => 'text-indigo-500 bg-indigo-50 dark:bg-indigo-900/20'
    };
@endphp

<div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm hover:shadow-md transition-all flex items-center gap-5">
    <div class="w-14 h-14 rounded-2xl flex items-center justify-center {{ $color }}">
        <i data-lucide="{{ $icon }}" class="w-7 h-7"></i>
    </div>
    <div>
        <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">{{ $label }}</p>
        <h4 class="text-2xl font-black text-slate-900 dark:text-white leading-none">
            {{ $value }}
        </h4>
    </div>
</div>
