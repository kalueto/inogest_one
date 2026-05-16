<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\User;
use App\Models\Company;

class AreasSeeder extends Seeder
{
    /**
     * Seed de Áreas Padrão para Economatos Industriais
     * 
     * Cria áreas operacionais típicas de um economato/centro de produção
     */
    public function run(): void
    {
        // Obter primeira empresa e primeiro usuário para associação
        $company = Company::first();
        $user = User::first();

        if (!$company || !$user) {
            $this->command->warn('⚠️  Nenhuma empresa ou usuário encontrado. Execute seeders de Company e User primeiro.');
            return;
        }

        $this->command->info('🏭 Criando áreas padrão para: ' . $company->name);

        $areas = [
            [
                'name' => 'Cozinha',
                'description' => 'Área de preparação de refeições e pratos principais',
                'responsible' => null,
                'budget' => 50000.00,
                'code' => 'COZ',
            ],
            [
                'name' => 'Bar',
                'description' => 'Área de bebidas, cafetaria e atendimento ao balcão',
                'responsible' => null,
                'budget' => 30000.00,
                'code' => 'BAR',
            ],
            [
                'name' => 'Pastelaria',
                'description' => 'Área de confeitaria, panificação e sobremesas',
                'responsible' => null,
                'budget' => 25000.00,
                'code' => 'PAS',
            ],
            [
                'name' => 'Produção',
                'description' => 'Área de produção industrial e processamento',
                'responsible' => null,
                'budget' => 80000.00,
                'code' => 'PRO',
            ],
            [
                'name' => 'Armazém',
                'description' => 'Área de armazenamento e logística de materiais',
                'responsible' => null,
                'budget' => 40000.00,
                'code' => 'ARM',
            ],
            [
                'name' => 'Limpeza',
                'description' => 'Área de higienização e manutenção de instalações',
                'responsible' => null,
                'budget' => 15000.00,
                'code' => 'LMP',
            ],
            [
                'name' => 'Administrativo',
                'description' => 'Área administrativa e escritório',
                'responsible' => null,
                'budget' => 20000.00,
                'code' => 'ADM',
            ],
        ];

        foreach ($areas as $areaData) {
            // Verificar se já existe
            $exists = Area::where('company_id', $company->id)
                         ->where('name', $areaData['name'])
                         ->exists();

            if ($exists) {
                $this->command->warn('  ⏭️  Área "' . $areaData['name'] . '" já existe, pulando...');
                continue;
            }

            Area::create([
                'company_id' => $company->id,
                'created_by' => $user->id,
                'name' => $areaData['name'],
                'description' => $areaData['description'],
                'responsible' => $areaData['responsible'],
                'budget' => $areaData['budget'],
                'code' => $areaData['code'],
                'is_active' => true,
            ]);

            $this->command->info('  ✅ Área "' . $areaData['name'] . '" criada com sucesso!');
        }

        $this->command->info('\n🎉 Áreas padrão criadas com sucesso!');
        $this->command->info('📊 Total de áreas: ' . Area::where('company_id', $company->id)->count());
    }
}
