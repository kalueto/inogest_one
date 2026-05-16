<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\WorkflowStep;
use Illuminate\Support\Facades\DB;

class WorkflowRuntime
{
    protected AutomationAuditService $audit;

    public function __construct(AutomationAuditService $audit)
    {
        $this->audit = $audit;
    }

    /**
     * Start/Resume execution of a run
     */
    public function execute(WorkflowRun $run): void
    {
        if ($run->status === 'completed' || $run->status === 'failed') {
            return;
        }

        $run->update(['status' => 'running', 'started_at' => $run->started_at ?? now()]);
        $this->audit->log($run, "Iniciando execução do workflow: {$run->definition->name}");

        try {
            $steps = $run->definition->steps;
            $currentIndex = $run->steps()->count();

            while ($currentIndex < count($steps)) {
                $stepConfig = $steps[$currentIndex];
                $result = $this->executeStep($run, $stepConfig, $currentIndex);

                if ($result === 'waiting') {
                    $run->update(['status' => 'waiting']);
                    return;
                }

                $currentIndex++;
            }

            $run->update(['status' => 'completed', 'completed_at' => now()]);
            $this->audit->log($run, "Workflow concluído com sucesso");
            $this->audit->auditAction($run, 'completed');

        } catch (\Exception $e) {
            $this->failRun($run, $e->getMessage());
        }
    }

    /**
     * Execute a single step
     */
    protected function executeStep(WorkflowRun $run, array $config, int $index): string
    {
        $step = WorkflowStep::create([
            'workflow_run_id' => $run->id,
            'step_index'      => $index,
            'step_type'       => $config['type'],
            'status'          => 'running',
            'started_at'      => now(),
            'input_data'      => $config,
        ]);

        $this->audit->log($run, "Executando etapa {$index}: {$config['type']}");

        try {
            $result = match ($config['type']) {
                'action'   => $this->handleAction($run, $config),
                'condition' => $this->handleCondition($run, $config),
                'approval' => $this->handleApproval($run, $config),
                'task'     => $this->handleTask($run, $config),
                default    => throw new \Exception("Tipo de etapa desconhecido: {$config['type']}"),
            };

            if ($result === 'waiting') {
                $step->update(['status' => 'waiting']);
                return 'waiting';
            }

            $step->update([
                'status'       => 'completed',
                'completed_at' => now(),
                'output_data'  => is_array($result) ? $result : ['result' => $result],
            ]);

            return 'next';

        } catch (\Exception $e) {
            $step->update(['status' => 'failed', 'output_data' => ['error' => $e->getMessage()]]);
            throw $e;
        }
    }

    protected function handleAction(WorkflowRun $run, array $config): bool
    {
        // Execute dynamic action (Job, Service call, etc.)
        // For now, placeholder for specific actions
        return true;
    }

    protected function handleCondition(WorkflowRun $run, array $config): bool
    {
        return app(RuleEvaluationService::class)->evaluate($config['conditions'], $run->context);
    }

    protected function handleApproval(WorkflowRun $run, array $config): string
    {
        // Initiate approval flow
        // return 'waiting' if needs human intervention
        return 'waiting'; 
    }

    protected function handleTask(WorkflowRun $run, array $config): string
    {
        app(SmartTaskService::class)->createTask([
            'company_id'  => $run->company_id,
            'title'       => $config['title'],
            'description' => $config['description'],
            'type'        => $config['task_type'] ?? 'operational',
            'priority'    => $config['priority'] ?? 'medium',
        ], $run);

        return 'next';
    }

    public function failRun(WorkflowRun $run, string $error): void
    {
        $run->update([
            'status'        => 'failed',
            'error_message' => $error,
            'completed_at'  => now(),
        ]);
        $this->audit->logFailure($run, new \Exception($error));
    }

    public function resumeAfterApproval(WorkflowRun $run): void
    {
        $this->execute($run);
    }

    public function resumeAfterTask(WorkflowRun $run): void
    {
        // Logic to check if task was the blocking step
        $this->execute($run);
    }
}
