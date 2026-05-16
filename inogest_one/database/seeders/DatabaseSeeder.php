<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Criar a empresa principal ────────────────────────────────────
        $company = Company::create([
            'name'   => 'Inogest Industrial',
            'slug'   => 'inogest-industrial',
            'nif'    => '5417230001',
            'email'  => 'geral@inogest.ao',
            'plan'   => 'master',
            'status' => 'active',
        ]);

        // ── 2. Criar Admin da empresa ────────────────────────────────────────
        $admin = User::create([
            'name'       => 'Administrador Inogest',
            'email'      => 'admin@inogest.ao',
            'password'   => Hash::make('password'),
            'company_id' => $company->id,
            'role'       => 'admin',
        ]);

        // ── 3. Criar empresa de teste (para validar isolamento) ───────────────
        $companyB = Company::create([
            'name'   => 'Empresa Beta Lda',
            'slug'   => 'empresa-beta',
            'nif'    => '5417230002',
            'email'  => 'geral@beta.ao',
            'plan'   => 'base',
            'status' => 'active',
        ]);

        $userB = User::create([
            'name'       => 'Gestor Beta',
            'email'      => 'gestor@beta.ao',
            'password'   => Hash::make('password'),
            'company_id' => $companyB->id,
            'role'       => 'manager',
        ]);

        // ── 4. Seeders de negócio (usam o admin para contexto) ───────────────
        $this->call([
            SuperAdminSeeder::class,
            InventorySeeder::class,
            FinancialInitialBalancesSeeder::class,
            M2JSeeder::class,
        ]);
    }
}
