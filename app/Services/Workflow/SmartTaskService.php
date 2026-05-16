<?php

namespace App\Services\Workflow;

use App\Models\Workflow\SmartTask;
use App\Models\Workflow\WorkflowRun;

class SmartTaskService
{
    /**
     * Create a new smart task
     */
    public function createTask(array $data, ?WorkflowRun $run = null): SmartTask
    {
        $task = SmartTask::create(array_merge($data, [
            'workflow_run_id' => $run?->id,
            'company_id'      => $data['company_id'] ?? $run?->company_id,
            'status'          => 'pending',
        ]));

        return $task;
    }

    /**
     * Complete a task
     */
    public function completeTask(SmartTask $task): void
    {
        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        if ($task->workflow_run_id) {
            // Check if workflow can proceed
            app(WorkflowRuntime::class)->resumeAfterTask($task->run);
        }
    }

    /**
     * Get pending tasks for a user
     */
    public function getPendingForUser(string $userId)
    {
        return SmartTask::where('assigned_to', $userId)
            ->pending()
            ->orderBy('priority', 'desc')
            ->orderBy('due_at', 'asc')
            ->get();
    }
}
