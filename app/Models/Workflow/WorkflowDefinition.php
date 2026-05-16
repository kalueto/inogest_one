<?php

namespace App\Models\Workflow;

use App\Models\Company;
use App\Models\User;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowDefinition extends Model
{
    use HasUuids, BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'trigger_type',
        'trigger_event',
        'trigger_conditions',
        'steps',
        'is_active',
        'priority',
        'settings',
        'created_by',
    ];

    protected $casts = [
        'trigger_conditions' => 'array',
        'steps'              => 'array',
        'settings'           => 'array',
        'is_active'          => 'boolean',
    ];

    /**
     * @return HasMany
     */
    public function runs(): HasMany
    {
        return $this->hasMany(WorkflowRun::class);
    }

    /**
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for active workflows
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for trigger type
     */
    public function scopeForTrigger($query, string $type)
    {
        return $query->where('trigger_type', $type);
    }
}
