<?php

namespace App\Services\Dashboard;

use App\Models\Balance;
use App\Models\CashBox;
use App\Models\Product;
use App\Models\InternalRequest;
use App\Models\PurchaseRequest;
use App\Models\Movement;
use Illuminate\Support\Facades\DB;

/**
 * DASHBOARD DATA SERVICE — Inogest-One
 * 
 * Provedor central de métricas e dados para os widgets do dashboard.
 * Garante que todos os dados respeitam o company_id (multi-tenant safe).
 */
class DashboardDataService
{
    /**
     * Estatísticas de Inventário.
     */
    public function getInventoryMetrics(?string $companyId): array
    {
        $products = Product::where('company_id', $companyId)
            ->withSum('lots', 'current_quantity')
            ->get();

        return [
            'total_products'    => $products->count(),
            'stock_alerts'      => $products->filter(fn($p) => $p->lots_sum_current_quantity <= $p->min_stock)->count(),
            'total_value'       => $products->sum(fn($p) => $p->lots_sum_current_quantity * $p->unit_price),
            'expiring_soon'     => \App\Models\Lot::where('company_id', $companyId)
                                    ->whereNotNull('expiration_date')
                                    ->where('expiration_date', '<=', now()->addDays(7))
                                    ->count(),
        ];
    }

    /**
     * Estatísticas Financeiras.
     */
    public function getFinanceMetrics(?string $companyId): array
    {
        $currentYear = now()->year;
        $currentMonth = now()->month;

        $revenueYtd = \App\Models\SalesMirror::where('company_id', $companyId)
            ->whereYear('sale_date', $currentYear)
            ->sum('amount') ?? 0;

        $monthlyRevenue = \App\Models\SalesMirror::where('company_id', $companyId)
            ->whereYear('sale_date', $currentYear)
            ->whereMonth('sale_date', $currentMonth)
            ->sum('amount') ?? 0;

        $monthlyExpenses = \App\Models\Balance::where('company_id', $companyId)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->sum('total_purchases') ?? 0;

        // Margem EBITDA simplificada: (Receita - Custos) / Receita
        $ebitdaMargin = 0;
        if ($revenueYtd > 0) {
            $totalExpensesYtd = \App\Models\Balance::where('company_id', $companyId)
                ->whereYear('date', $currentYear)
                ->sum('total_purchases') ?? 0;
            $ebitdaMargin = (($revenueYtd - $totalExpensesYtd) / $revenueYtd) * 100;
        }

        return [
            'latest_balance'    => Balance::where('company_id', $companyId)->orderBy('date', 'desc')->first()?->final_balance ?? 0,
            'cash_box_balance'  => CashBox::where('company_id', $companyId)->sum('amount'),
            'monthly_revenue'   => $monthlyRevenue,
            'monthly_expenses'  => $monthlyExpenses,
            'total_revenue_ytd' => $revenueYtd,
            'ebitda_margin'     => max(0, $ebitdaMargin), // Não mostrar negativo para margem simplificada se preferir
        ];
    }

    /**
     * Estatísticas de Compras/Requisições.
     */
    public function getProcurementMetrics(?string $companyId): array
    {
        return [
            'pending_internal_requests' => InternalRequest::where('company_id', $companyId)->where('status', 'pendente')->count(),
            'pending_purchase_requests' => PurchaseRequest::where('company_id', $companyId)->where('status', 'pendente')->count(),
        ];
    }

    /**
     * Movimentações recentes.
     */
    public function getRecentActivity(?string $companyId, int $limit = 10)
    {
        return Movement::where('company_id', $companyId)
            ->with(['product', 'user', 'area'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Estatísticas de Vendas.
     */
    public function getSalesMetrics(?string $companyId): array
    {
        return [
            'total_today' => 0, // Implementar integração com vendas
            'average_ticket' => 0,
            'growth_pct' => 0,
        ];
    }

    /**
     * Estatísticas de Auditoria e Utilizadores.
     */
    public function getAdminMetrics(?string $companyId): array
    {
        return [
            'active_count' => \App\Models\User::where('company_id', $companyId)->where('is_active', true)->count(),
            'pending_audits' => 0,
        ];
    }

    /**
     * Estatísticas de Plataforma (Global).
     */
    public function getPlatformMetrics(): array
    {
        return [
            'total_tenants' => \App\Models\Company::count(),
            'active_tenants' => \App\Models\Company::where('status', 'active')->count(),
        ];
    }

    /**
     * Dados para gráficos (exemplo: stock por categoria).
     */
    public function getStockByCategory(?string $companyId): array
    {
        return Product::where('company_id', $companyId)
            ->withSum('lots', 'current_quantity')
            ->get()
            ->groupBy('category')
            ->map(fn($group) => [
                'category' => $group->first()->category,
                'value' => $group->sum(fn($p) => $p->lots_sum_current_quantity * $p->unit_price)
            ])
            ->values()
            ->toArray();
    }
}
