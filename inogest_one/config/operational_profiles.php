<?php

/**
 * OPERATIONAL PROFILES CONFIGURATION — Inogest-One
 *
 * Centraliza o COMPORTAMENTO OPERACIONAL de cada perfil.
 * Define qual dashboard, widgets, sidebar group, módulos prioritários
 * e KPIs são relevantes para cada tipo de utilizador.
 *
 * IMPORTANTE: Este ficheiro NÃO controla permissões (RBAC).
 * Controla apenas a EXPERIÊNCIA VISUAL do utilizador.
 *
 * Estrutura por perfil:
 *   - dashboard:        tipo de dashboard a renderizar
 *   - sidebar_group:    grupo prioritário na sidebar
 *   - priority_modules: módulos que aparecem primeiro
 *   - widgets:          widgets a mostrar no dashboard
 *   - kpis:             KPIs relevantes para este perfil
 */

return [

    // ══════════════════════════════════════════════════════════════════
    // PERFIS OPERACIONAIS
    // ══════════════════════════════════════════════════════════════════

    'profiles' => [

        'chef_cozinha' => [
            'dashboard'        => 'kitchen',
            'sidebar_group'    => 'kitchen',
            'priority_modules' => ['inventory', 'production', 'requisitions'],
            'widgets'          => [
                'stock_alerts',
                'pending_requisitions',
                'expiring_lots',
                'daily_consumption',
            ],
            'kpis' => [
                'total_stock_value',
                'items_below_minimum',
                'pending_orders',
                'lots_expiring_soon',
            ],
        ],

        'chefe_bar' => [
            'dashboard'        => 'bar',
            'sidebar_group'    => 'bar',
            'priority_modules' => ['inventory', 'losses', 'sales_mirror'],
            'widgets'          => [
                'bar_stock_summary',
                'beverage_analytics',
                'loss_alerts',
                'daily_sales',
            ],
            'kpis' => [
                'bar_stock_value',
                'loss_percentage',
                'top_selling_items',
                'stock_turnover',
            ],
        ],

        'tecnico_compras' => [
            'dashboard'        => 'purchasing',
            'sidebar_group'    => 'purchasing',
            'priority_modules' => ['suppliers', 'invoices', 'purchase_requests', 'purchase_plans'],
            'widgets'          => [
                'pending_purchase_requests',
                'supplier_performance',
                'invoice_summary',
                'price_trends',
            ],
            'kpis' => [
                'total_purchases_month',
                'pending_requests_count',
                'supplier_count',
                'average_delivery_time',
            ],
        ],

        'supervisor_administrativo' => [
            'dashboard'        => 'administrative',
            'sidebar_group'    => 'admin',
            'priority_modules' => ['users', 'areas', 'audit', 'reports'],
            'widgets'          => [
                'user_activity',
                'system_audit',
                'department_overview',
                'recent_changes',
            ],
            'kpis' => [
                'active_users',
                'total_areas',
                'audit_entries_today',
                'system_health',
            ],
        ],

        'supervisor_vendas' => [
            'dashboard'        => 'sales',
            'sidebar_group'    => 'sales',
            'priority_modules' => ['sales_mirror', 'reports', 'analytics'],
            'widgets'          => [
                'daily_sales_chart',
                'top_products',
                'sales_comparison',
                'revenue_trend',
            ],
            'kpis' => [
                'total_sales_today',
                'total_sales_month',
                'average_ticket',
                'top_selling_category',
            ],
        ],

        'contabilista' => [
            'dashboard'        => 'finance',
            'sidebar_group'    => 'finance',
            'priority_modules' => ['balances', 'cash_boxes', 'invoices', 'reports'],
            'widgets'          => [
                'financial_summary',
                'cash_flow_chart',
                'expense_breakdown',
                'pending_reconciliation',
            ],
            'kpis' => [
                'total_revenue_month',
                'total_expenses_month',
                'net_result',
                'cash_balance',
            ],
        ],

        'gestor_maximo' => [
            'dashboard'        => 'executive',
            'sidebar_group'    => 'executive',
            'priority_modules' => ['dashboard', 'reports', 'analytics', 'balances'],
            'widgets'          => [
                'executive_summary',
                'financial_overview',
                'stock_health',
                'team_performance',
            ],
            'kpis' => [
                'total_revenue',
                'total_expenses',
                'stock_value',
                'active_employees',
            ],
        ],

        'pca' => [
            'dashboard'        => 'board',
            'sidebar_group'    => 'executive',
            'priority_modules' => ['dashboard', 'analytics', 'reports'],
            'widgets'          => [
                'company_health_index',
                'strategic_kpis',
                'monthly_trends',
                'ai_insights',
            ],
            'kpis' => [
                'company_health_score',
                'revenue_growth',
                'cost_efficiency',
                'operational_score',
            ],
        ],

        'super_admin_platform' => [
            'dashboard'        => 'platform',
            'sidebar_group'    => 'platform',
            'priority_modules' => ['tenants', 'plans', 'billing', 'system_health'],
            'widgets'          => [
                'tenant_overview',
                'platform_stats',
                'billing_summary',
                'system_alerts',
            ],
            'kpis' => [
                'total_tenants',
                'active_subscriptions',
                'mrr',
                'system_uptime',
            ],
        ],
    ],

    // ══════════════════════════════════════════════════════════════════
    // FALLBACK POR ROLE
    // ══════════════════════════════════════════════════════════════════
    // Quando o utilizador NÃO tem um operational_profile atribuído,
    // o sistema usa esta tabela para mapear o role a um perfil padrão.

    'role_fallback' => [
        'super_admin'  => 'super_admin_platform',
        'admin'        => 'gestor_maximo',
        'gestor'       => 'gestor_maximo',
        'manager'      => 'supervisor_administrativo',
        'operador'     => 'chef_cozinha',
        'visualizador' => 'contabilista',
    ],

    // ══════════════════════════════════════════════════════════════════
    // DEFAULT (se nenhum match for encontrado)
    // ══════════════════════════════════════════════════════════════════

    'default' => [
        'dashboard'        => 'default',
        'sidebar_group'    => 'default',
        'priority_modules' => [],
        'widgets'          => [],
        'kpis'             => [],
    ],
];
