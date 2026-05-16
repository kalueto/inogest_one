<?php

/**
 * DASHBOARD CONFIGURATION — Inogest-One
 * 
 * Centraliza a definição de widgets, atalhos e layouts para cada perfil operacional.
 */

return [

    'profiles' => [

        'chef_cozinha' => [
            'view'    => 'dashboard.profiles.kitchen',
            'widgets' => [
                'stock-alerts',
                'daily-production',
                'pending-requisitions',
                'waste-summary',
            ],
            'kpis' => [
                'total_stock_value',
                'items_below_minimum',
                'pending_requisitions_count',
            ],
            'shortcuts' => [
                ['label' => 'Nova Requisição', 'route' => 'internal-requests.create', 'icon' => 'plus-circle'],
                ['label' => 'Inventário Turno', 'route' => 'shift-inventory.index', 'icon' => 'clock'],
            ],
        ],

        'chefe_bar' => [
            'view'    => 'dashboard.profiles.bar',
            'widgets' => [
                'bar-stock-alerts',
                'loss-summary',
                'top-beverages',
                'sales-mirror-daily',
            ],
            'kpis' => [
                'bar_stock_value',
                'daily_losses_value',
                'sales_mirror_count',
            ],
            'shortcuts' => [
                ['label' => 'Registar Perda', 'route' => 'loss-control.create', 'icon' => 'alert-triangle'],
                ['label' => 'Espelhamento', 'route' => 'sales-mirror.index', 'icon' => 'copy'],
            ],
        ],

        'tecnico_compras' => [
            'view'    => 'dashboard.profiles.purchasing',
            'widgets' => [
                'pending-purchase-requests',
                'supplier-performance',
                'recent-invoices',
                'stock-out-alerts',
            ],
            'kpis' => [
                'pending_requests_total',
                'active_suppliers_count',
                'monthly_purchase_value',
            ],
            'shortcuts' => [
                ['label' => 'Nova Factura', 'route' => 'invoices.create', 'icon' => 'file-plus'],
                ['label' => 'Plano Compras', 'route' => 'purchase-plans.index', 'icon' => 'shopping-bag'],
            ],
        ],

        'contabilista' => [
            'view'    => 'dashboard.profiles.finance',
            'widgets' => [
                'cash-flow',
                'revenue-expense-chart',
                'pending-reconciliations',
                'recent-expenses',
            ],
            'kpis' => [
                'current_cash_balance',
                'monthly_revenue',
                'monthly_expenses',
            ],
            'shortcuts' => [
                ['label' => 'Novo Lançamento', 'route' => 'balances.create', 'icon' => 'plus'],
                ['label' => 'Fechar Caixa', 'route' => 'cash-boxes.index', 'icon' => 'lock'],
            ],
        ],

        'supervisor_vendas' => [
            'view'    => 'dashboard.profiles.sales',
            'widgets' => [
                'daily-sales-performance',
                'top-products-sales',
                'sales-targets',
                'customer-trends',
            ],
            'kpis' => [
                'total_sales_today',
                'average_ticket',
                'sales_growth_pct',
            ],
            'shortcuts' => [
                ['label' => 'Relatório Vendas', 'route' => 'advanced-reports.index', 'icon' => 'bar-chart'],
            ],
        ],

        'supervisor_administrativo' => [
            'view'    => 'dashboard.profiles.administrative',
            'widgets' => [
                'user-activity-log',
                'system-health-status',
                'audit-alerts',
                'area-stock-overview',
            ],
            'kpis' => [
                'active_users_count',
                'total_areas_count',
                'pending_audits',
            ],
            'shortcuts' => [
                ['label' => 'Gerir Utilizadores', 'route' => 'users.index', 'icon' => 'users'],
                ['label' => 'Auditoria', 'route' => 'admin.audit.index', 'icon' => 'shield'],
            ],
        ],

        'gestor_maximo' => [
            'view'    => 'dashboard.profiles.executive',
            'widgets' => [
                'executive-summary',
                'department-performance',
                'profit-margin-chart',
                'global-stock-health',
            ],
            'kpis' => [
                'total_revenue_ytd',
                'ebitda_margin',
                'global_stock_value',
            ],
            'shortcuts' => [
                ['label' => 'Visão Global', 'route' => 'dashboard', 'icon' => 'eye'],
                ['label' => 'Relatórios Avançados', 'route' => 'advanced-reports.index', 'icon' => 'file-text'],
            ],
        ],

        'pca' => [
            'view'    => 'dashboard.profiles.board',
            'widgets' => [
                'strategic-insights',
                'company-health-index',
                'market-trends',
                'risk-assessment',
            ],
            'kpis' => [
                'strategic_score',
                'revenue_growth_yoy',
                'cost_efficiency_index',
            ],
            'shortcuts' => [
                ['label' => 'Insights IA', 'route' => 'dashboard', 'icon' => 'zap'],
            ],
        ],

        'super_admin_platform' => [
            'view'    => 'dashboard.profiles.platform',
            'widgets' => [
                'tenant-status-summary',
                'billing-health',
                'platform-usage-stats',
                'critical-system-logs',
            ],
            'kpis' => [
                'total_active_tenants',
                'mrr_current',
                'system_uptime_pct',
            ],
            'shortcuts' => [
                ['label' => 'Empresas', 'route' => 'admin.companies.index', 'icon' => 'building'],
                ['label' => 'Backups', 'route' => 'admin.backups.index', 'icon' => 'hard-drive'],
            ],
        ],
    ],

    // Mapeamento de Widgets para Módulos (Gating)
    'widget_modules' => [
        'stock-alerts'               => 'inventory',
        'daily-production'           => 'production_control',
        'pending-requisitions'       => 'requisitions',
        'waste-summary'              => 'inventory',
        'bar-stock-alerts'           => 'inventory',
        'loss-summary'               => 'inventory',
        'top-beverages'              => 'inventory',
        'sales-mirror-daily'         => 'sales_mirror',
        'pending-purchase-requests'  => 'purchasing',
        'supplier-performance'       => 'purchasing',
        'recent-invoices'            => 'purchasing',
        'stock-out-alerts'           => 'inventory',
        'cash-flow'                  => 'finance',
        'revenue-expense-chart'      => 'finance',
        'pending-reconciliations'    => 'finance',
        'recent-expenses'            => 'finance',
        'daily-sales-performance'    => 'sales_mirror',
        'top-products-sales'         => 'sales_mirror',
        'sales-targets'              => 'sales_mirror',
        'customer-trends'            => 'sales_mirror',
        'user-activity-log'          => 'users',
        'system-health-status'       => 'audit',
        'audit-alerts'               => 'audit',
        'area-stock-overview'        => 'inventory',
        'executive-summary'          => 'analytics',
        'department-performance'     => 'analytics',
        'profit-margin-chart'        => 'finance',
        'global-stock-health'        => 'inventory',
        'strategic-insights'         => 'analytics',
        'company-health-index'       => 'analytics',
        'tenant-status-summary'      => 'platform',
        'billing-health'             => 'platform',
    ],
];
