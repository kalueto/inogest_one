<?php

use App\Models\Workflow\WorkflowDefinition;
use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\WorkflowStep;
use App\Models\Workflow\WorkflowLog;
use App\Models\Workflow\SmartTask;
use App\Models\Workflow\ApprovalFlow;
use Illuminate\Support\Str;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$company = \App\Models\Company::first();
if (!$company) {
    echo "Nenhuma empresa encontrada.\n";
    exit;
}

$definitions = WorkflowDefinition::where('company_id', $company->id)->get();

foreach ($definitions as $def) {
    // Criar uma execução concluída
    $run1 = WorkflowRun::create([
        'id' => Str::uuid(),
        'company_id' => $company->id,
        'workflow_definition_id' => $def->id,
        'status' => 'completed',
        'context' => ['source' => 'system_test', 'user' => 'admin'],
        'started_at' => now()->subHours(5),
        'completed_at' => now()->subHours(4),
    ]);

    WorkflowLog::create([
        'workflow_run_id' => $run1->id,
        'level' => 'info',
        'message' => 'Workflow iniciado automaticamente.',
    ]);

    WorkflowStep::create([
        'workflow_run_id' => $run1->id,
        'step_index' => 0,
        'step_type' => 'action',
        'status' => 'completed',
        'started_at' => now()->subHours(5),
        'completed_at' => now()->subHours(5)->addMinutes(2),
    ]);

    // Criar uma execução em curso
    $run2 = WorkflowRun::create([
        'id' => Str::uuid(),
        'company_id' => $company->id,
        'workflow_definition_id' => $def->id,
        'status' => 'running',
        'context' => ['source' => 'realtime_event', 'product_id' => 'abc-123'],
        'started_at' => now()->subMinutes(30),
    ]);

    WorkflowLog::create([
        'workflow_run_id' => $run2->id,
        'level' => 'info',
        'message' => 'Trigger disparado: Stock crítico detectado.',
    ]);

    WorkflowStep::create([
        'workflow_run_id' => $run2->id,
        'step_index' => 0,
        'step_type' => 'condition',
        'status' => 'completed',
        'started_at' => now()->subMinutes(30),
        'completed_at' => now()->subMinutes(28),
        'output_data' => ['condition_met' => true]
    ]);

    // Criar uma tarefa pendente
    SmartTask::create([
        'company_id' => $company->id,
        'workflow_run_id' => $run2->id,
        'title' => 'Validar reposição: ' . $def->name,
        'description' => 'Necessário validação manual para prosseguir com a automação.',
        'type' => 'operational',
        'priority' => 'high',
        'status' => 'pending',
        'due_at' => now()->addHours(24),
    ]);
}

echo "Dados de demonstração de automação criados.\n";
