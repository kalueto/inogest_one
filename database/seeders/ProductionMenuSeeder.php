<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OperationalProfile;
use App\Models\ProfileExperience;
use Illuminate\Support\Str;

/**
 * Seeder: Adiciona os novos menus de Produção ao perfil chefe_cozinha
 * e reorganiza o menu lateral sem remover funcionalidades existentes.
 *
 * REGRA: updateOrCreate garante idempotência — pode ser executado várias vezes.
 */
class ProductionMenuSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Garantir que o perfil Chefe de Cozinha existe ───────────────
        $chef = OperationalProfile::firstOrCreate(
            ['slug' => 'chefe_cozinha'],
            [
                'id'         => (string) Str::uuid(),
                'name'       => 'Chefe de Cozinha',
                'icon'       => 'utensils',
                'color'      => '#F97316',
                'sort_order' => 10,
                'is_active'  => true,
            ]
        );

        // Actualizar campos sem tocar no id
        $chef->update(['name' => 'Chefe de Cozinha', 'icon' => 'utensils', 'color' => '#F97316']);

        // ─── 2. Garantir que o perfil Supervisor Administrativo existe ────
        $supervisor = OperationalProfile::firstOrCreate(
            ['slug' => 'supervisor_administrativo'],
            [
                'id'         => (string) Str::uuid(),
                'name'       => 'Supervisor Administrativo',
                'icon'       => 'clipboard-list',
                'color'      => '#6366F1',
                'sort_order' => 20,
                'is_active'  => true,
            ]
        );

        $supervisor->update(['name' => 'Supervisor Administrativo', 'icon' => 'clipboard-list', 'color' => '#6366F1']);

        // ─── 3. Menus de Produção para Chefe de Cozinha ───────────────────
        $productionMenus = [
            // PRÉ-PRODUÇÃO
            [
                'key'        => 'production.yields',
                'label'      => 'Gestão de Rendimentos',
                'route'      => 'production.yields.index',
                'icon'       => 'pie-chart',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 100,
            ],
            [
                'key'        => 'production.dosing',
                'label'      => 'Central de Dosagem',
                'route'      => 'production.dosing.index',
                'icon'       => 'scale',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 110,
            ],
            [
                'key'        => 'production.map',
                'label'      => 'Mapa de Produção',
                'route'      => 'production.map.index',
                'icon'       => 'calendar-days',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 120,
            ],

            // EXISTENTES — garantir coerência
            [
                'key'        => 'recipes',
                'label'      => 'Fichas Técnicas',
                'route'      => 'bom.index',
                'icon'       => 'clipboard-list',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 130,
            ],
            [
                'key'        => 'inventory.area',
                'label'      => 'Estoque por Área',
                'route'      => 'area-inventory.index',
                'icon'       => 'layout-grid',
                'config'     => json_encode(['group' => 'Operação', 'badge' => null]),
                'sort_order' => 200,
            ],
            [
                'key'        => 'inventory.shift',
                'label'      => 'Inventário de Turno',
                'route'      => 'shift-inventory.index',
                'icon'       => 'clock',
                'config'     => json_encode(['group' => 'Operação', 'badge' => null]),
                'sort_order' => 210,
            ],
            [
                'key'        => 'loss.control',
                'label'      => 'Controle de Perdas',
                'route'      => 'loss-control.index',
                'icon'       => 'trending-down',
                'config'     => json_encode(['group' => 'Operação', 'badge' => null]),
                'sort_order' => 220,
            ],
            [
                'key'        => 'purchase.requests',
                'label'      => 'Requisições',
                'route'      => 'purchase-requests.index',
                'icon'       => 'shopping-cart',
                'config'     => json_encode(['group' => 'Compras', 'badge' => null]),
                'sort_order' => 300,
            ],
        ];

        foreach ($productionMenus as $menu) {
            ProfileExperience::updateOrCreate(
                [
                    'operational_profile_id' => $chef->id,
                    'key'                    => $menu['key'],
                ],
                [
                    'id'         => (string) Str::uuid(),
                    'type'       => 'menu',
                    'label'      => $menu['label'],
                    'route'      => $menu['route'],
                    'icon'       => $menu['icon'],
                    'config'     => $menu['config'],
                    'sort_order' => $menu['sort_order'],
                    'is_visible' => true,
                ]
            );
        }

        // ─── 4. Menus de Produção para Supervisor Administrativo ──────────
        $supervisorMenus = [
            [
                'key'        => 'production.dosing.view',
                'label'      => 'Lotes de Dosagem',
                'route'      => 'production.dosing.index',
                'icon'       => 'scale',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 100,
            ],
            [
                'key'        => 'production.map.view',
                'label'      => 'Mapa de Produção',
                'route'      => 'production.map.index',
                'icon'       => 'calendar-days',
                'config'     => json_encode(['group' => 'Produção', 'badge' => null]),
                'sort_order' => 110,
            ],
            [
                'key'        => 'purchase.plans',
                'label'      => 'Planos de Compras',
                'route'      => 'purchase-plans.index',
                'icon'       => 'shopping-bag',
                'config'     => json_encode(['group' => 'Compras', 'badge' => null]),
                'sort_order' => 200,
            ],
            [
                'key'        => 'sales.import',
                'label'      => 'Importar Vendas',
                'route'      => 'sales.import',
                'icon'       => 'upload',
                'config'     => json_encode(['group' => 'Operação', 'badge' => null]),
                'sort_order' => 210,
            ],
        ];

        foreach ($supervisorMenus as $menu) {
            ProfileExperience::updateOrCreate(
                [
                    'operational_profile_id' => $supervisor->id,
                    'key'                    => $menu['key'],
                ],
                [
                    'id'         => (string) Str::uuid(),
                    'type'       => 'menu',
                    'label'      => $menu['label'],
                    'route'      => $menu['route'],
                    'icon'       => $menu['icon'],
                    'config'     => $menu['config'],
                    'sort_order' => $menu['sort_order'],
                    'is_visible' => true,
                ]
            );
        }

        $this->command->info('✅ ProductionMenuSeeder: menus de produção adicionados aos perfis operacionais.');
    }
}
