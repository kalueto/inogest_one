<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Company;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $companyId = $company ? $company->id : null;

        $areas = [
            ['name' => 'Cozinha', 'description' => 'Área de preparação de refeições'],
            ['name' => 'Bar', 'description' => 'Serviço de bebidas e balcão'],
            ['name' => 'Café', 'description' => 'Área de cafetaria e snacks'],
            ['name' => 'Pastelaria', 'description' => 'Produção de bolos e doces'],
            ['name' => 'Economato', 'description' => 'Gestão central de stock e compras'],
            ['name' => 'Receção', 'description' => 'Atendimento e check-in'],
            ['name' => 'Quartos', 'description' => 'Serviço de andares e limpeza de quartos'],
            ['name' => 'Manutenção', 'description' => 'Reparações e conservação'],
            ['name' => 'Administração', 'description' => 'Gestão executiva'],
            ['name' => 'Recursos Humanos', 'description' => 'Gestão de pessoal'],
            ['name' => 'Financeiro', 'description' => 'Contabilidade e tesouraria'],
            ['name' => 'Limpeza', 'description' => 'Serviços gerais de limpeza'],
        ];

        foreach ($areas as $area) {
            Area::create([
                'company_id' => $companyId,
                'name' => $area['name'],
                'description' => $area['description'],
                'is_active' => true,
            ]);
        }
    }
}
