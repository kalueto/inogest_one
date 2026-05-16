<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Workflow\WorkflowDefinition;
use Illuminate\Database\Seeder;

class WorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (!$company) return;

        // 1. Workflow: Stock Crítico -> Requisição Automática
        WorkflowDefinition::create([
            'company_id' => $company->id,
            'name' => 'Reposição Automática de Stock',
            'description' => 'Gera automaticamente uma requisição interna quando o stock atinge o nível crítico.',
            'trigger_type' => 'event',
            'trigger_event' => 'App\Events\Inventory\StockCritical',
            'trigger_conditions' => [
                'logic' => 'AND',
                'rules' => [
                    ['field' => 'quantity', 'operator' => '<', 'value' => 5],
                    ['field' => 'product_category', 'operator' => '==', 'value' => 'Essential'],
                ]
            ],
            'steps' => [
                [
                    'type' => 'action',
                    'action' => 'notify_manager',
                    'title' => 'Notificar Gestor de Stock'
                ],
                [
                    'type' => 'task',
                    'title' => 'Validar Requisição de Compra',
                    'description' => 'Stock crítico detectado para o produto. Por favor validar a necessidade de compra.',
                    'priority' => 'high'
                ]
            ],
            'is_active' => true,
            'priority' => 10
        ]);

        // 2. Workflow: Despesa Alta -> Approval Flow
        WorkflowDefinition::create([
            'company_id' => $company->id,
            'name' => 'Aprovação de Despesa Elevada',
            'description' => 'Inicia fluxo de aprovação multinível para despesas acima de 50.000 Kz.',
            'trigger_type' => 'event',
            'trigger_event' => 'App\Events\Finance\ExpenseCreated',
            'trigger_conditions' => [
                'logic' => 'AND',
                'rules' => [
                    ['field' => 'amount', 'operator' => '>', 'value' => 50000],
                ]
            ],
            'steps' => [
                [
                    'type' => 'approval',
                    'levels' => 2,
                    'roles' => ['manager', 'admin']
                ],
                [
                    'type' => 'action',
                    'action' => 'mark_as_approved',
                    'title' => 'Actualizar Estado da Despesa'
                ]
            ],
            'is_active' => true,
            'priority' => 20
        ]);
    }
}
