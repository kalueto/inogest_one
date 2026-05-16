<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OperationalProfile;
use App\Models\ProfileExperience;
use Illuminate\Support\Str;

class OperationalProfilesSeeder extends Seeder
{
    public function run()
    {
        $profiles = [
            // Perfis de Produção
            [
                'slug' => 'chefe_cozinha',
                'name' => 'Chefe de Cozinha',
                'description' => 'Gerencia a produção da cozinha, controlo de stock e desperdício',
                'icon' => 'fas fa-utensils',
                'color' => '#F97316',
                'sort_order' => 10,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'kitchen_dashboard', 'label' => 'Dashboard Cozinha', 'component' => 'dashboard.kitchen', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'food_cost', 'label' => 'Food Cost', 'component' => 'kpi.food-cost', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'waste_rate', 'label' => 'Taxa de Desperdício', 'component' => 'kpi.waste-rate', 'sort_order' => 2],
                    ['type' => 'kpi', 'key' => 'inventory_critical', 'label' => 'Stock Crítico', 'component' => 'kpi.critical-stock', 'sort_order' => 3],
                    ['type' => 'menu', 'key' => 'production', 'label' => 'Produção', 'route' => '/production', 'icon' => 'fas fa-industry', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'inventory', 'label' => 'Inventário', 'route' => '/inventory', 'icon' => 'fas fa-boxes', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'recipes', 'label' => 'Fichas Técnicas', 'route' => '/recipes', 'icon' => 'fas fa-clipboard-list', 'sort_order' => 3],
                    ['type' => 'widget', 'key' => 'daily_consumption', 'label' => 'Consumo Diário', 'component' => 'widget.daily-consumption', 'sort_order' => 1],
                    ['type' => 'widget', 'key' => 'expiring_products', 'label' => 'Produtos a Expirar', 'component' => 'widget.expiring-products', 'sort_order' => 2],
                    ['type' => 'shortcut', 'key' => 'new_requisition', 'label' => 'Nova Requisição', 'route' => '/requisitions/create', 'icon' => 'fas fa-plus', 'sort_order' => 1],
                    ['type' => 'shortcut', 'key' => 'shift_inventory', 'label' => 'Inventário Turno', 'route' => '/inventory/shift', 'icon' => 'fas fa-clipboard', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'kitchen_shift', 'label' => 'Inventário de Turno', 'route' => 'production.kitchen-shift', 'icon' => 'fas fa-exchange-alt', 'sort_order' => 15],
                    ['type' => 'menu', 'key' => 'display_stock', 'label' => 'Gestão de Vitrine', 'route' => 'production.display-stock', 'icon' => 'fas fa-store', 'sort_order' => 20],
                ]
            ],
            [
                'slug' => 'chefe_bar',
                'name' => 'Chefe de Bar',
                'description' => 'Gerencia o bar, controlo de bebidas e consumo',
                'icon' => 'fas fa-cocktail',
                'color' => '#3B82F6',
                'sort_order' => 20,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'bar_dashboard', 'label' => 'Dashboard Bar', 'component' => 'dashboard.bar', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'beverage_cost', 'label' => 'Custo Bebidas', 'component' => 'kpi.beverage-cost', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'top_selling', 'label' => 'Mais Vendidos', 'component' => 'kpi.top-selling', 'sort_order' => 2],
                    ['type' => 'kpi', 'key' => 'stockout_risk', 'label' => 'Risco Ruptura', 'component' => 'kpi.stockout-risk', 'sort_order' => 3],
                    ['type' => 'menu', 'key' => 'beverages', 'label' => 'Bebidas', 'route' => '/beverages', 'icon' => 'fas fa-wine-bottle', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'consumption', 'label' => 'Consumo', 'route' => '/consumption/bar', 'icon' => 'fas fa-chart-line', 'sort_order' => 2],
                    ['type' => 'widget', 'key' => 'hourly_consumption', 'label' => 'Consumo por Hora', 'component' => 'widget.hourly-consumption', 'sort_order' => 1],
                ]
            ],
            [
                'slug' => 'operador_caixa',
                'name' => 'Operador de Caixa',
                'description' => 'Atendimento ao público e vendas na vitrine',
                'icon' => 'fas fa-cash-register',
                'color' => '#EAB308',
                'sort_order' => 25,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'menu', 'key' => 'display_shift', 'label' => 'Inventário da Vitrine', 'route' => 'sales.display-shift', 'icon' => 'fas fa-clipboard-list', 'sort_order' => 10],
                ]
            ],
            
            // Perfis de Compras
            [
                'slug' => 'tecnico_compras',
                'name' => 'Técnico de Compras',
                'description' => 'Responsável pelas compras e gestão de fornecedores',
                'icon' => 'fas fa-shopping-cart',
                'color' => '#10B981',
                'sort_order' => 30,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'procurement_dashboard', 'label' => 'Dashboard Compras', 'component' => 'dashboard.procurement', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'pending_orders', 'label' => 'Pedidos Pendentes', 'component' => 'kpi.pending-orders', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'monthly_spending', 'label' => 'Gasto Mensal', 'component' => 'kpi.monthly-spending', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'weekly_requests', 'label' => 'Requisições Semanais', 'route' => '/procurement/weekly', 'icon' => 'fas fa-calendar-week', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'suppliers', 'label' => 'Fornecedores', 'route' => '/suppliers', 'icon' => 'fas fa-truck', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'purchase_orders', 'label' => 'Ordens de Compra', 'route' => '/purchase-orders', 'icon' => 'fas fa-file-invoice', 'sort_order' => 3],
                    ['type' => 'widget', 'key' => 'price_comparison', 'label' => 'Comparativo Preços', 'component' => 'widget.price-comparison', 'sort_order' => 1],
                ]
            ],
            
            // Perfis Administrativos
            [
                'slug' => 'supervisor_administrativo',
                'name' => 'Supervisor Administrativo',
                'description' => 'Gestão do economato e operações administrativas',
                'icon' => 'fas fa-building',
                'color' => '#8B5CF6',
                'sort_order' => 40,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'admin_dashboard', 'label' => 'Dashboard Administrativo', 'component' => 'dashboard.admin', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'cash_balance', 'label' => 'Saldo Caixa', 'component' => 'kpi.cash-balance', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'total_requisitions', 'label' => 'Requisições Hoje', 'component' => 'kpi.today-requisitions', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'cash_box', 'label' => 'Gestão de Caixa', 'route' => '/cash-box', 'icon' => 'fas fa-money-bill-wave', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'economato', 'label' => 'Economato', 'route' => '/economato', 'icon' => 'fas fa-warehouse', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'reports', 'label' => 'Relatórios', 'route' => '/reports', 'icon' => 'fas fa-chart-bar', 'sort_order' => 3],
                ]
            ],
            
            // Perfis Financeiros
            [
                'slug' => 'contabilista',
                'name' => 'Contabilista',
                'description' => 'Gestão financeira e fiscal da empresa',
                'icon' => 'fas fa-calculator',
                'color' => '#EF4444',
                'sort_order' => 50,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'financial_dashboard', 'label' => 'Dashboard Financeiro', 'component' => 'dashboard.financial', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'revenue', 'label' => 'Receita', 'component' => 'kpi.revenue', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'expenses', 'label' => 'Despesas', 'component' => 'kpi.expenses', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'accounting', 'label' => 'Contabilidade', 'route' => '/accounting', 'icon' => 'fas fa-book', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'taxes', 'label' => 'Impostos', 'route' => '/taxes', 'icon' => 'fas fa-file-invoice-dollar', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'audit', 'label' => 'Auditoria', 'route' => '/audit', 'icon' => 'fas fa-shield-alt', 'sort_order' => 3],
                ]
            ],
            
            // Perfis Executivos
            [
                'slug' => 'pca_executivo',
                'name' => 'PCA Executivo',
                'description' => 'Visão estratégica e governação corporativa',
                'icon' => 'fas fa-crown',
                'color' => '#F59E0B',
                'sort_order' => 60,
                'is_system' => true,
                'experiences' => [
                    ['type' => 'dashboard', 'key' => 'executive_dashboard', 'label' => 'Painel Executivo', 'component' => 'dashboard.executive', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'company_valuation', 'label' => 'Valor da Empresa', 'component' => 'kpi.valuation', 'sort_order' => 1],
                    ['type' => 'kpi', 'key' => 'market_benchmark', 'label' => 'Benchmark Mercado', 'component' => 'kpi.market-benchmark', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'strategic', 'label' => 'Estratégico', 'route' => '/strategic', 'icon' => 'fas fa-chart-line', 'sort_order' => 1],
                    ['type' => 'menu', 'key' => 'ai_insights', 'label' => 'Insights IA', 'route' => '/ai-insights', 'icon' => 'fas fa-brain', 'sort_order' => 2],
                    ['type' => 'menu', 'key' => 'governance', 'label' => 'Governação', 'route' => '/governance', 'icon' => 'fas fa-gavel', 'sort_order' => 3],
                ]
            ],
        ];
        
        foreach ($profiles as $profileData) {
            $experiences = $profileData['experiences'] ?? [];
            unset($profileData['experiences']);
            
            $profile = OperationalProfile::updateOrCreate(
                ['slug' => $profileData['slug']],
                $profileData
            );
            
            // Adicionar experiências
            foreach ($experiences as $exp) {
                ProfileExperience::updateOrCreate(
                    [
                        'operational_profile_id' => $profile->id,
                        'type' => $exp['type'],
                        'key' => $exp['key'],
                    ],
                    array_merge($exp, ['operational_profile_id' => $profile->id])
                );
            }
        }
    }
}
