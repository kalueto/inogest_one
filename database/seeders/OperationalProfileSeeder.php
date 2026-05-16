<?php

namespace Database\Seeders;

use App\Models\OperationalProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OperationalProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            [
                'slug'           => 'chef_cozinha',
                'name'           => 'Chefe de Cozinha',
                'description'    => 'Perfil focado em controlo de produção, inventário de cozinha e requisições de ingredientes.',
                'icon'           => 'chef-hat',
                'color'          => '#EF4444', // Red 500
                'dashboard_type' => 'kitchen',
                'is_system'      => true,
            ],
            [
                'slug'           => 'chefe_bar',
                'name'           => 'Chefe de Bar',
                'description'    => 'Perfil focado em stock de bebidas, análise de perdas e espelhamento de vendas de bar.',
                'icon'           => 'wine',
                'color'          => '#8B5CF6', // Violet 500
                'dashboard_type' => 'bar',
                'is_system'      => true,
            ],
            [
                'slug'           => 'tecnico_compras',
                'name'           => 'Técnico de Compras',
                'description'    => 'Perfil especializado em gestão de fornecedores, facturas e execução do plano de compras.',
                'icon'           => 'shopping-cart',
                'color'          => '#F59E0B', // Amber 500
                'dashboard_type' => 'purchasing',
                'is_system'      => true,
            ],
            [
                'slug'           => 'supervisor_administrativo',
                'name'           => 'Supervisor Administrativo',
                'description'    => 'Perfil focado em gestão de utilizadores, auditoria do sistema e relatórios operacionais.',
                'icon'           => 'briefcase',
                'color'          => '#6366F1', // Indigo 500
                'dashboard_type' => 'administrative',
                'is_system'      => true,
            ],
            [
                'slug'           => 'supervisor_vendas',
                'name'           => 'Supervisor de Vendas',
                'description'    => 'Perfil focado em análise de facturação, performance de produtos e indicadores de venda.',
                'icon'           => 'trending-up',
                'color'          => '#10B981', // Emerald 500
                'dashboard_type' => 'sales',
                'is_system'      => true,
            ],
            [
                'slug'           => 'contabilista',
                'name'           => 'Contabilista',
                'description'    => 'Perfil focado em controlo financeiro, reconciliação de caixas e despesas.',
                'icon'           => 'calculator',
                'color'          => '#0EA5E9', // Sky 500
                'dashboard_type' => 'finance',
                'is_system'      => true,
            ],
            [
                'slug'           => 'gestor_maximo',
                'name'           => 'Gestor Máximo',
                'description'    => 'Visão executiva 360º de todos os módulos da empresa.',
                'icon'           => 'crown',
                'color'          => '#D946EF', // Fuchsia 500
                'dashboard_type' => 'executive',
                'is_system'      => true,
            ],
            [
                'slug'           => 'pca',
                'name'           => 'Presidente do Conselho',
                'description'    => 'Insights estratégicos de alto nível e indicadores de saúde da empresa.',
                'icon'           => 'building-2',
                'color'          => '#1E3A5F', // Deep Navy
                'dashboard_type' => 'board',
                'is_system'      => true,
            ],
            [
                'slug'           => 'super_admin_platform',
                'name'           => 'Super Admin Plataforma',
                'description'    => 'Gestão global da plataforma NexaOne, tenants, planos e infraestrutura.',
                'icon'           => 'shield-check',
                'color'          => '#DC2626', // Red 600
                'dashboard_type' => 'platform',
                'is_system'      => true,
            ],
        ];

        foreach ($profiles as $profile) {
            OperationalProfile::updateOrCreate(
                ['slug' => $profile['slug']],
                $profile
            );
        }
    }
}
