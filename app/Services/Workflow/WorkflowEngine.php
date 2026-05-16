<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowDefinition;
use App\Models\Workflow\WorkflowRun;
use Illuminate\Support\Facades\DB;

class WorkflowEngine
{
    protected TriggerResolver $triggerResolver;
    protected WorkflowContextResolver $contextResolver;
    protected WorkflowRuntime $runtime;

    public function __construct(
        TriggerResolver $triggerResolver,
        WorkflowContextResolver $contextResolver,
        WorkflowRuntime $runtime
    ) {
        $this->triggerResolver = $triggerResolver;
        $this->contextResolver = $contextResolver;
        $this->runtime = $runtime;
    }

    /**
     * Dispatch workflows based on an event
     */
    public function dispatchEvent(string $eventClass, array $data = []): void
    {
        $workflows = $this->triggerResolver->resolveForEvent($eventClass, $data);

        foreach ($workflows as $workflow) {
            $this->startRun($workflow, $data);
        }
    }

    /**
     * Start a new workflow run
     */
    public function startRun(WorkflowDefinition $workflow, array $initialContext = []): WorkflowRun
    {
        return DB::transaction(function () use ($workflow, $initialContext) {
            $context = $this->contextResolver->resolve($initialContext);

            $run = WorkflowRun::create([
                'company_id'             => $workflow->company_id,
                'workflow_definition_id' => $workflow->id,
                'status'                 => 'pending',
                'context'                => $context,
                'variables'              => [],
            ]);

            // Execute asynchronously or synchronously
            // For now, synchronous execution
            $this->runtime->execute($run);

            return $run;
        });
    }

    /**
     * Start a manual workflow
     */
    public function startManual(string $workflowId, array $context = []): WorkflowRun
    {
        $workflow = WorkflowDefinition::findOrFail($workflowId);
        return $this->startRun($workflow, $context);
    }
}
