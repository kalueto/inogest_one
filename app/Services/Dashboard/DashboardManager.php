<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Services\OperationalProfileService;
use Illuminate\Support\Facades\Auth;

/**
 * DASHBOARD MANAGER — Inogest-One
 * 
 * Orquestrador central da experiência do dashboard.
 * Resolve a view, os widgets e os dados necessários.
 */
class DashboardManager
{
    use \App\Traits\ResolvesCompanyContext;

    public function __construct(
        protected OperationalProfileService $profileService,
        protected WidgetResolver $widgetResolver,
        protected DashboardDataService $dataService
    ) {}

    /**
     * Resolve o contexto completo do dashboard para o utilizador actual.
     */
    public function resolve(?User $user = null): array
    {
        /** @var \App\Models\User $user */
        $user = $user ?? Auth::user();
        if (!$user) return [];

        $profileSlug = $user->operationalProfileSlug() ?? $this->getFallbackProfile($user);
        
        // Ensure we always have a valid config, defaulting to gestor_maximo
        $config = config("dashboards.profiles.{$profileSlug}") ?? config('dashboards.profiles.gestor_maximo');

        $allowedWidgets = $this->widgetResolver->filterAllowed($config['widgets'] ?? [], $user);

        return [
            'view'               => $config['view'] ?? 'dashboard',
            'widgets'            => $allowedWidgets,
            'kpis'               => $config['kpis'] ?? [],
            'shortcuts'          => $config['shortcuts'] ?? [],
            'data'               => $this->loadRequiredData($allowedWidgets, $user),
            'profile'            => $profileSlug,
            'operationalProfile' => $this->profileService->current(),
        ];
    }

    /**
     * Carrega os dados necessários para os widgets permitidos.
     */
    protected function loadRequiredData(array $widgets, User $user): array
    {
        $companyId = app()->bound('current_company_id') ? app('current_company_id') : $user->company_id;
        
        // Se ainda for null e for super admin, tentar resolver
        if (!$companyId && $user->role === 'super_admin') {
            $companyId = $this->resolveCompanyId(null, false);
        }

        $data = [];

        // Carregamento inteligente baseado nos widgets activos
        if ($companyId && array_intersect($widgets, ['stock-alerts', 'stock-out-alerts', 'global-stock-health'])) {
            $data['inventory'] = $this->dataService->getInventoryMetrics($companyId);
        }

        if ($companyId && array_intersect($widgets, ['cash-flow', 'revenue-expense-chart', 'finance-overview'])) {
            $data['finance'] = $this->dataService->getFinanceMetrics($companyId);
        }

        if ($companyId && array_intersect($widgets, ['daily-sales-performance', 'top-products-sales', 'sales-targets'])) {
            $data['sales'] = $this->dataService->getSalesMetrics($companyId);
        }

        if ($companyId && array_intersect($widgets, ['user-activity-log', 'system-health-status', 'audit-alerts'])) {
            $data['users'] = $this->dataService->getAdminMetrics($companyId);
        }

        if (array_intersect($widgets, ['tenant-status-summary', 'billing-health', 'platform-usage-stats'])) {
            $data['platform'] = $this->dataService->getPlatformMetrics();
        }

        $data['activity'] = $companyId ? $this->dataService->getRecentActivity($companyId) : collect();

        return $data;
    }

    /**
     * Fallback para quando o utilizador não tem perfil atribuído.
     */
    protected function getFallbackProfile(User $user): string
    {
        return config("operational_profiles.role_fallback.{$user->role}", 'gestor_maximo');
    }
}
