<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\WorkflowLog;
use App\Services\AuditService;
use Illuminate\Support\Facades\Log;

class AutomationAuditService
{
    /**
     * Log a workflow message
     */
    public function log(WorkflowRun $run, string $message, string $level = 'info', array $context = []): WorkflowLog
    {
        $log = WorkflowLog::create([
            'workflow_run_id' => $run->id,
            'level'           => $level,
            'message'         => $message,
            'context'         => $context,
        ]);

        // Also log to Laravel logs for server-side observability
        Log::channel('workflow')->$level("Workflow [{$run->id}]: {$message}", $context);

        return $log;
    }

    /**
     * Record a system-level audit for a workflow action
     */
    public function auditAction(WorkflowRun $run, string $action, ?string $note = null): void
    {
        AuditService::record(
            auditable: $run,
            action: $action,
            note: $note ?? "Ação automática do workflow: {$run->definition->name}"
        );
    }

    /**
     * Log a failure
     */
    public function logFailure(WorkflowRun $run, \Exception $e, array $context = []): void
    {
        $this->log($run, "Falha na execução: " . $e->getMessage(), 'error', array_merge([
            'exception' => get_class($e),
            'trace'     => $e->getTraceAsString(),
        ], $context));

        $this->auditAction($run, 'failed', $e->getMessage());
    }
}
