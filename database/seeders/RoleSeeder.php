<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'slug'            => 'super_admin',
                'name'            => 'Super Admin',
                'hierarchy_level' => 100,
                'is_system'       => true,
                'description'     => 'Acesso total à plataforma SaaS, tenants e infraestrutura.',
            ],
            [
                'slug'            => 'pca',
                'name'            => 'PCA',
                'hierarchy_level' => 90,
                'is_system'       => true,
                'description'     => 'Autoridade máxima da empresa. Visão estratégica e aprovações executivas.',
            ],
            [
                'slug'            => 'director',
                'name'            => 'Director',
                'hierarchy_level' => 80,
                'is_system'       => true,
                'description'     => 'Gestão estratégica de múltiplos departamentos ou divisões.',
            ],
            [
                'slug'            => 'gestor',
                'name'            => 'Gestor',
                'hierarchy_level' => 70,
                'is_system'       => true,
                'description'     => 'Gestão operacional de uma unidade ou departamento específico.',
            ],
            [
                'slug'            => 'supervisor',
                'name'            => 'Supervisor',
                'hierarchy_level' => 60,
                'is_system'       => true,
                'description'     => 'Supervisão directa de áreas operacionais e validação de turnos.',
            ],
            [
                'slug'            => 'operador',
                'name'            => 'Operador',
                'hierarchy_level' => 50,
                'is_system'       => true,
                'description'     => 'Execução de tarefas diárias e inserção de dados operacionais.',
            ],
            [
                'slug'            => 'auditor',
                'name'            => 'Auditor',
                'hierarchy_level' => 40,
                'is_system'       => true,
                'description'     => 'Consulta e validação de processos para compliance e investigação.',
            ],
            [
                'slug'            => 'visualizador',
                'name'            => 'Visualizador',
                'hierarchy_level' => 10,
                'is_system'       => true,
                'description'     => 'Acesso apenas de leitura para relatórios e painéis de consulta.',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }
}
