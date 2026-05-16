<?php

namespace App\Services\Workflow;

use App\Models\Workflow\ApprovalFlow;
use App\Models\Workflow\WorkflowRun;
use Illuminate\Database\Eloquent\Model;

class ApprovalEngine
{
    /**
     * Start a new approval flow
     */
    public function initiate(Model $approvable, array $steps, ?WorkflowRun $run = null): ApprovalFlow
    {
        $flow = ApprovalFlow::create([
            'company_id'      => $approvable->company_id,
            'workflow_run_id' => $run?->id,
            'approvable_type' => get_class($approvable),
            'approvable_id'   => $approvable->getKey(),
            'current_level'   => 1,
            'total_levels'    => count($steps),
            'status'          => 'pending',
            'steps'           => $steps,
        ]);

        return $flow;
    }

    /**
     * Process an approval at the current level
     */
    public function approve(ApprovalFlow $flow, string $userId, ?string $note = null): bool
    {
        $currentStep = $flow->steps[$flow->current_level - 1] ?? null;

        if (!$currentStep) {
            return false;
        }

        // Logic to verify if userId can approve this level
        // (Simplified for now: assume valid if called)

        if ($flow->current_level < $flow->total_levels) {
            $flow->current_level++;
            $flow->save();
        } else {
            $flow->status = 'completed';
            $flow->save();

            // If linked to a workflow, notify the runtime
            if ($flow->workflow_run_id) {
                app(WorkflowRuntime::class)->resumeAfterApproval($flow->run);
            }
        }

        return true;
    }

    /**
     * Reject an approval flow
     */
    public function reject(ApprovalFlow $flow, string $userId, string $reason): void
    {
        $flow->status = 'rejected';
        $flow->save();

        if ($flow->workflow_run_id) {
            app(WorkflowRuntime::class)->failRun($flow->run, "Rejeitado na etapa {$flow->current_level}: {$reason}");
        }
    }
}
