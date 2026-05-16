<?php

/**
 * SIDEBAR CONFIGURATION
 * 
 * Configuração central da navegação dinâmica inteligente
 * Adaptativa por tenant, plano, role, permissões e perfil operacional
 */

return [

    /**
     * DASHBOARD
     */
    'dashboard' => [
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'route' => 'dashboard',
        'module' => null,
        'roles' => [],
        'profiles' => [],
        'permissions' => [],
        'badge' => null,
        'order' => 1,
    ],

    /**
     * OPERAÇÕES - Grupo Principal
     */
    'operations' => [
        'label' => 'Operações',
        'icon' => 'package',
        'order' => 10,
        'items' => [

            'production' => [
                'label' => 'Produção',
                'icon' => 'factory',
                'route' => 'production.index',
                'module' => 'production',
                'roles' => ['chef_cozinha', 'chefe_bar', 'supervisor_producao', 'gestor_maximo', 'pca'],
                'profiles' => ['production', 'management', 'executive'],
                'permissions' => ['view_production'],
                'order' => 1,
            ],

            'stock' => [
                'label' => 'Stock',
                'icon' => 'boxes',
                'route' => 'stock.index',
                'module' => 'stock',
                'roles' => ['chef_cozinha', 'chefe_bar', 'tecnico_compras', 'supervisor_producao', 'gestor_maximo', 'pca'],
                'profiles' => ['production', 'warehouse', 'management', 'executive'],
                'permissions' => ['view_stock'],
                'order' => 2,
            ],

            'requisitions' => [
                'label' => 'Requisições',
                'icon' => 'clipboard-list',
                'route' => 'requisitions.index',
                'module' => 'requisitions',
                'roles' => ['chef_cozinha', 'chefe_bar', 'tecnico_compras', 'supervisor_producao', 'gestor_maximo'],
                'profiles' => ['production', 'warehouse', 'management'],
                'permissions' => ['view_requisitions'],
                'order' => 3,
            ],

            'losses' => [
                'label' => 'Perdas',
                'icon' => 'alert-triangle',
                'route' => 'losses.index',
                'module' => 'losses',
                'roles' => ['chef_cozinha', 'chefe_bar', 'supervisor_producao', 'gestor_maximo'],
                'profiles' => ['production', 'management'],
                'permissions' => ['view_losses'],
                'order' => 4,
            ],

            'consumption' => [
                'label' => 'Consumo',
                'icon' => 'trending-down',
                'route' => 'consumption.index',
                'module' => 'consumption',
                'roles' => ['chef_cozinha', 'chefe_bar', 'supervisor_producao', 'gestor_maximo', 'pca'],
                'profiles' => ['production', 'management', 'executive'],
                'permissions' => ['view_consumption'],
                'order' => 5,
            ],

        ],
    ],

    /**
     * COMPRAS - Grupo Principal
     */
    'purchases' => [
        'label' => 'Compras',
        'icon' => 'shopping-cart',
        'order' => 20,
        'items' => [

            'suppliers' => [
                'label' => 'Fornecedores',
                'icon' => 'truck',
                'route' => 'suppliers.index',
                'module' => 'suppliers',
                'roles' => ['tecnico_compras', 'gestor_maximo', 'pca'],
                'profiles' => ['procurement', 'management', 'executive'],
                'permissions' => ['view_suppliers'],
                'order' => 1,
            ],

            'invoices' => [
                'label' => 'Facturas',
                'icon' => 'receipt',
                'route' => 'invoices.index',
                'module' => 'invoices',
                'roles' => ['tecnico_compras', 'contabilista', 'gestor_maximo', 'pca'],
                'profiles' => ['procurement', 'finance', 'management', 'executive'],
                'permissions' => ['view_invoices'],
                'order' => 2,
            ],

            'purchase_plans' => [
                'label' => 'Planos de Compra',
                'icon' => 'calendar',
                'route' => 'purchase-plans.index',
                'module' => 'purchase_plans',
                'roles' => ['tecnico_compras', 'gestor_maximo', 'pca'],
                'profiles' => ['procurement', 'management', 'executive'],
                'permissions' => ['view_purchase_plans'],
                'order' => 3,
            ],

            'purchase_requests' => [
                'label' => 'Requisições de Compra',
                'icon' => 'list-checks',
                'route' => 'purchase-requests.index',
                'module' => 'purchase_requests',
                'roles' => ['tecnico_compras', 'supervisor_producao', 'gestor_maximo'],
                'profiles' => ['procurement', 'production', 'management'],
                'permissions' => ['view_purchase_requests'],
                'order' => 4,
            ],

        ],
    ],

    /**
     * FINANCEIRO - Grupo Principal
     */
    'finance' => [
        'label' => 'Financeiro',
        'icon' => 'wallet',
        'order' => 30,
        'items' => [

            'cash_box' => [
                'label' => 'Caixa',
                'icon' => 'coins',
                'route' => 'cash-box.index',
                'module' => 'cash_box',
                'roles' => ['contabilista', 'gestor_maximo', 'pca'],
                'profiles' => ['finance', 'management', 'executive'],
                'permissions' => ['view_cash_box'],
                'order' => 1,
            ],

            'balances' => [
                'label' => 'Saldos',
                'icon' => 'scale',
                'route' => 'balances.index',
                'module' => 'balances',
                'roles' => ['contabilista', 'gestor_maximo', 'pca'],
                'profiles' => ['finance', 'management', 'executive'],
                'permissions' => ['view_balances'],
                'order' => 2,
            ],

            'expenses' => [
                'label' => 'Despesas',
                'icon' => 'trending-up',
                'route' => 'expenses.index',
                'module' => 'expenses',
                'roles' => ['contabilista', 'gestor_maximo', 'pca'],
                'profiles' => ['finance', 'management', 'executive'],
                'permissions' => ['view_expenses'],
                'order' => 3,
            ],

            'reconciliation' => [
                'label' => 'Reconciliação',
                'icon' => 'check-circle',
                'route' => 'reconciliation.index',
                'module' => 'reconciliation',
                'roles' => ['contabilista', 'gestor_maximo', 'pca'],
                'profiles' => ['finance', 'management', 'executive'],
                'permissions' => ['view_reconciliation'],
                'order' => 4,
            ],

        ],
    ],

    /**
     * COMERCIAL - Grupo Principal
     */
    'commercial' => [
        'label' => 'Comercial',
        'icon' => 'trending-up',
        'order' => 40,
        'items' => [

            'sales' => [
                'label' => 'Vendas',
                'icon' => 'bar-chart-3',
                'route' => 'sales.index',
                'module' => 'sales',
                'roles' => ['supervisor_vendas', 'gestor_maximo', 'pca'],
                'profiles' => ['sales', 'management', 'executive'],
                'permissions' => ['view_sales'],
                'order' => 1,
            ],

            'customers' => [
                'label' => 'Clientes',
                'icon' => 'users',
                'route' => 'customers.index',
                'module' => 'customers',
                'roles' => ['supervisor_vendas', 'gestor_maximo', 'pca'],
                'profiles' => ['sales', 'management', 'executive'],
                'permissions' => ['view_customers'],
                'order' => 2,
            ],

            'analytics' => [
                'label' => 'Analytics',
                'icon' => 'activity',
                'route' => 'analytics.index',
                'module' => 'analytics',
                'roles' => ['supervisor_vendas', 'gestor_maximo', 'pca'],
                'profiles' => ['sales', 'management', 'executive'],
                'permissions' => ['view_analytics'],
                'order' => 3,
            ],

        ],
    ],

    /**
     * INTELIGÊNCIA - Grupo Principal
     */
    'intelligence' => [
        'label' => 'Inteligência',
        'icon' => 'brain',
        'order' => 50,
        'items' => [

            'insights' => [
                'label' => 'Insights IA',
                'icon' => 'sparkles',
                'route' => 'insights.index',
                'module' => 'ai_insights',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['view_ai_insights'],
                'order' => 1,
            ],

            'predictions' => [
                'label' => 'Previsões',
                'icon' => 'crystal-ball',
                'route' => 'predictions.index',
                'module' => 'predictions',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['view_predictions'],
                'order' => 2,
            ],

            'reports' => [
                'label' => 'Relatórios',
                'icon' => 'file-text',
                'route' => 'reports.index',
                'module' => 'reports',
                'roles' => ['gestor_maximo', 'pca', 'contabilista'],
                'profiles' => ['management', 'executive', 'finance'],
                'permissions' => ['view_reports'],
                'order' => 3,
            ],

        ],
    ],

    /**
     * AUTOMAÇÃO - Grupo Principal
     */
    'automation' => [
        'label' => 'Automação',
        'icon' => 'zap',
        'order' => 60,
        'items' => [

            'automation_dashboard' => [
                'label' => 'Centro de Comando',
                'icon' => 'layout-dashboard',
                'route' => 'automation.index',
                'module' => 'automation',
                'roles' => ['gestor_maximo', 'pca', 'tecnico_compras', 'contabilista'],
                'profiles' => ['management', 'executive', 'procurement', 'finance'],
                'permissions' => ['view_automation'],
                'order' => 1,
            ],

            'workflows' => [
                'label' => 'Workflows',
                'icon' => 'git-branch',
                'route' => 'automation.workflows',
                'module' => 'automation',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['manage_workflows'],
                'order' => 2,
            ],

            'tasks' => [
                'label' => 'Tarefas Inteligentes',
                'icon' => 'check-square',
                'route' => 'automation.tasks',
                'module' => 'automation',
                'roles' => [],
                'profiles' => [],
                'permissions' => [],
                'order' => 3,
            ],

            'approvals' => [
                'label' => 'Aprovações',
                'icon' => 'user-check',
                'route' => 'automation.approvals',
                'module' => 'automation',
                'roles' => ['gestor_maximo', 'pca', 'contabilista'],
                'profiles' => ['management', 'executive', 'finance'],
                'permissions' => ['view_approvals'],
                'order' => 4,
            ],

        ],
    ],

    /**
     * ADMINISTRAÇÃO - Grupo Principal
     */
    'administration' => [
        'label' => 'Administração',
        'icon' => 'settings',
        'order' => 100,
        'items' => [

            'users' => [
                'label' => 'Utilizadores',
                'icon' => 'users-cog',
                'route' => 'users.index',
                'module' => 'user_management',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['manage_users'],
                'order' => 1,
            ],

            'areas' => [
                'label' => 'Áreas',
                'icon' => 'map',
                'route' => 'areas.index',
                'module' => 'areas',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['manage_areas'],
                'order' => 2,
            ],

            'settings' => [
                'label' => 'Configurações',
                'icon' => 'sliders',
                'route' => 'settings.index',
                'module' => 'settings',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['manage_settings'],
                'order' => 3,
            ],

            'audit_logs' => [
                'label' => 'Logs de Auditoria',
                'icon' => 'shield-alert',
                'route' => 'audit-logs.index',
                'module' => 'audit',
                'roles' => ['gestor_maximo', 'pca'],
                'profiles' => ['management', 'executive'],
                'permissions' => ['view_audit_logs'],
                'order' => 4,
            ],

        ],
    ],

    /**
     * SUPER ADMIN - Grupo Principal (Apenas para super_admin_platform)
     */
    'super_admin' => [
        'label' => 'Super Admin',
        'icon' => 'shield-admin',
        'order' => 200,
        'items' => [

            'tenants' => [
                'label' => 'Tenants',
                'icon' => 'building-2',
                'route' => 'admin.tenants.index',
                'module' => null,
                'roles' => ['super_admin_platform'],
                'profiles' => [],
                'permissions' => ['manage_tenants'],
                'order' => 1,
            ],

            'plans' => [
                'label' => 'Planos',
                'icon' => 'package-2',
                'route' => 'admin.plans.index',
                'module' => null,
                'roles' => ['super_admin_platform'],
                'profiles' => [],
                'permissions' => ['manage_plans'],
                'order' => 2,
            ],

            'billing' => [
                'label' => 'Billing',
                'icon' => 'credit-card',
                'route' => 'admin.billing.index',
                'module' => null,
                'roles' => ['super_admin_platform'],
                'profiles' => [],
                'permissions' => ['manage_billing'],
                'order' => 3,
            ],

            'platform_logs' => [
                'label' => 'Logs da Plataforma',
                'icon' => 'server',
                'route' => 'admin.logs.index',
                'module' => null,
                'roles' => ['super_admin_platform'],
                'profiles' => [],
                'permissions' => ['view_platform_logs'],
                'order' => 4,
            ],

        ],
    ],

];
