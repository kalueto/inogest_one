<?php

namespace App\Models\Workflow;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ApprovalFlow extends Model
{
    use HasUuids, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'workflow_run_id',
        'approvable_type',
        'approvable_id',
        'current_level',
        'total_levels',
        'status',
        'steps',
    ];

    protected $casts = [
        'steps' => 'array',
    ];

    /**
     * @return MorphTo
     */
    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(WorkflowRun::class, 'workflow_run_id');
    }
}
