<?php

namespace App\Models\Workflow;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowStep extends Model
{
    use HasUuids, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'workflow_run_id',
        'step_index',
        'step_type',
        'status',
        'input_data',
        'output_data',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'input_data'   => 'array',
        'output_data'  => 'array',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(WorkflowRun::class, 'workflow_run_id');
    }
}
