<?php

namespace App\Models\Workflow;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkflowRun extends Model
{
    use HasUuids, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'workflow_definition_id',
        'status',
        'context',
        'variables',
        'started_at',
        'completed_at',
        'error_message',
    ];

    protected $casts = [
        'context'      => 'array',
        'variables'    => 'array',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function definition(): BelongsTo
    {
        return $this->belongsTo(WorkflowDefinition::class, 'workflow_definition_id');
    }

    /**
     * @return HasMany
     */
    public function steps(): HasMany
    {
        return $this->hasMany(WorkflowStep::class);
    }

    /**
     * @return HasMany
     */
    public function logs(): HasMany
    {
        return $this->hasMany(WorkflowLog::class);
    }

    /**
     * @return HasMany
     */
    public function smartTasks(): HasMany
    {
        return $this->hasMany(SmartTask::class);
    }

    /**
     * @return HasMany
     */
    public function approvalFlows(): HasMany
    {
        return $this->hasMany(ApprovalFlow::class);
    }
}
