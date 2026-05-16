<?php

namespace Database\Seeders;

use App\Models\RoleCapability;
use App\Enums\RoleLevel;
use Illuminate\Database\Seeder;

class RoleCapabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $capabilities = [
            [
                'capability'    => 'approve_high_value',
                'min_hierarchy' => RoleLevel::DIRECTOR->value,
                'description'   => 'Autoridade para aprovar transações de alto impacto financeiro.',
            ],
            [
                'capability'    => 'manage_workflows',
                'min_hierarchy' => RoleLevel::GESTOR->value,
                'description'   => 'Configuração e gestão de fluxos de automação e regras operacionais.',
            ],
            [
                'capability'    => 'access_audit_logs',
                'min_hierarchy' => RoleLevel::AUDITOR->value,
                'description'   => 'Acesso aos logs de auditoria e trilhas de compliance do sistema.',
            ],
            [
                'capability'    => 'manage_ai_rules',
                'min_hierarchy' => RoleLevel::PCA->value,
                'description'   => 'Governança máxima sobre os modelos de IA e regras de decisão estratégica.',
            ],
            [
                'capability'    => 'manage_tenants',
                'min_hierarchy' => RoleLevel::SUPER_ADMIN->value,
                'description'   => 'Gestão global de empresas (tenants) e infraestrutura SaaS.',
            ],
            [
                'capability'    => 'close_shift',
                'min_hierarchy' => RoleLevel::SUPERVISOR->value,
                'description'   => 'Autoridade para validar e encerrar turnos operacionais.',
            ],
        ];

        foreach ($capabilities as $cap) {
            RoleCapability::updateOrCreate(
                ['capability' => $cap['capability']],
                $cap
            );
        }
    }
}
