<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowDefinition;
use Illuminate\Support\Collection;

class TriggerResolver
{
    /**
     * Resolve workflows for a specific event
     */
    public function resolveForEvent(string $eventClass, array $eventData = []): Collection
    {
        return WorkflowDefinition::active()
            ->where('trigger_type', 'event')
            ->where('trigger_event', $eventClass)
            ->get()
            ->filter(function ($workflow) use ($eventData) {
                if (empty($workflow->trigger_conditions)) {
                    return true;
                }

                return app(RuleEvaluationService::class)->evaluate(
                    $workflow->trigger_conditions,
                    $eventData
                );
            });
    }

    /**
     * Resolve workflows for a scheduled run
     */
    public function resolveScheduled(): Collection
    {
        return WorkflowDefinition::active()
            ->where('trigger_type', 'schedule')
            ->get();
    }
}
