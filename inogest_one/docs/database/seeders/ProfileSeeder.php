<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Company;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $companyId = $company ? $company->id : null;

        $profiles = [
            [
                'name' => 'Técnico de Compras',
                'access_level' => 'user',
                'description' => 'Responsável por registar produtos e gerir stock',
                'permissions' => [
                    'create_products', 
                    'manage_stock', 
                    'generate_reports', 
                    'export_data', 
                    'view_dashboard'
                ],
            ],
            [
                'name' => 'Supervisor do Economato',
                'access_level' => 'manager',
                'description' => 'Gestão total do economato e aprovação de pedidos',
                'permissions' => [
                    'create_products', 
                    'edit_products', 
                    'manage_stock', 
                    'approve_requisitions', 
                    'generate_reports', 
                    'export_data', 
                    'view_dashboard'
                ],
            ],
            [
                'name' => 'Auditor Financeiro',
                'access_level' => 'user',
                'description' => 'Consulta de balanços e relatórios financeiros',
                'permissions' => [
                    'manage_balances', 
                    'generate_reports', 
                    'export_data', 
                    'view_dashboard'
                ],
            ],
        ];

        foreach ($profiles as $profile) {
            Profile::create([
                'company_id' => $companyId,
                'name' => $profile['name'],
                'access_level' => $profile['access_level'],
                'description' => $profile['description'],
                'permissions' => $profile['permissions'],
                'is_active' => true,
            ]);
        }
    }
}
