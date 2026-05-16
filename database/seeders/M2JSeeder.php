<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Company;
use App\Models\User;
use App\Models\OperationalProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class M2JSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Criar ou obter a empresa M2J
        $company = Company::updateOrCreate(
            ['slug' => 'm2j-tecnologias'],
            [
                'name'   => 'M2J Tecnologias',
                'nif'    => '5417650034',
                'email'  => 'olimpiokalueto@gmail.com',
                'plan'   => 'enterprise',
                'plan_item_limit' => 9999,
                'status' => 'active',
                'address' => 'Luanda, Angola',
            ]
        );

        // 2. Obter um utilizador para ser o criador (Super Admin)
        $creator = User::where('role', 'super_admin')->first();

        // 3. Criar a área de Gestão de estoque
        $area = Area::updateOrCreate(
            [
                'company_id' => $company->id,
                'name'       => 'Gestão de estoque',
            ],
            [
                'description' => 'Área responsável pelo controlo de stock e inventário da M2J',
                'code'        => 'ESTOQUE',
                'created_by'  => $creator?->id,
                'is_active'   => true,
            ]
        );

        // 4. Obter o perfil operacional de Gestor Máximo (ou similar)
        $operationalProfile = OperationalProfile::where('slug', 'gestor_maximo')->first();

        // 5. Criar o utilizador
        $user = User::updateOrCreate(
            ['email' => 'olimpiokalueto@gmail.com'],
            [
                'name'                   => 'Olimpiko Kalueto',
                'password'               => Hash::make('M2J@Inogest2026'),
                'company_id'             => $company->id,
                'role'                   => 'admin',
                'area_id'                => $area->id,
                'operational_profile_id' => $operationalProfile?->id,
                'is_active'              => true,
            ]
        );

        $this->command->info('✅ Empresa M2J Tecnologias configurada!');
        $this->command->info('✅ Utilizador olimpiokalueto@gmail.com criado como ADMIN.');
        $this->command->info('🔑 Senha para teste: M2J@Inogest2026');
    }
}
