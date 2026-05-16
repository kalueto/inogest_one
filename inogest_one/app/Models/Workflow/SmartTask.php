<?php

namespace App\Models\Workflow;

use App\Models\User;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmartTask extends Model
{
    use HasUuids, BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'company_id',
        'workflow_run_id',
        'title',
        'description',
        'type',
        'priority',
        'status',
        'assigned_to',
        'due_at',
        'metadata',
    ];

    protected $casts = [
        'due_at'   => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * @return BelongsTo
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return BelongsTo
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(WorkflowRun::class, 'workflow_run_id');
    }

    /**
     * Scope for pending tasks
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for critical tasks
     */
    public function scopeCritical($query)
    {
        return $query->where('priority', 'critical');
    }
}
