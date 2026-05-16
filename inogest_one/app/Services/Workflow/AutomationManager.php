<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowDefinition;
use Illuminate\Support\Collection;

class AutomationManager
{
    protected WorkflowEngine $engine;
    protected RuleEvaluationService $rules;
    protected SmartTaskService $tasks;

    public function __construct(
        WorkflowEngine $engine,
        RuleEvaluationService $rules,
        SmartTaskService $tasks
    ) {
        $this->engine = $engine;
        $this->rules = $rules;
        $this->tasks = $tasks;
    }

    /**
     * Entry point for system events
     */
    public function handleEvent(string $event, array $data = []): void
    {
        $this->engine->dispatchEvent($event, $data);
    }

    /**
     * Evaluate business rules
     */
    public function evaluateRules(array $conditions, array $data): bool
    {
        return $this->rules->evaluate($conditions, $data);
    }

    /**
     * Get active workflows for current tenant
     */
    public function getActiveWorkflows(): Collection
    {
        return WorkflowDefinition::active()->get();
    }

    /**
     * Create a smart task
     */
    public function createSmartTask(array $data): void
    {
        $this->tasks->createTask($data);
    }
}
