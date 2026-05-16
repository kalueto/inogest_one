<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class InternalRequest extends Model
{
    use HasFactory, BelongsToCompany, HasUuids, SoftDeletes;

    protected $fillable = [
        'requested_by',
        'approved_by',
        'area_id',      // FK para areas (novo)
        'department',   // String deprecated (manter temporariamente)
        'status',
        'notes',
        'approved_at',
        'delivered_at',
    ];

    protected $casts = [
        'status' => 'string',
        'approved_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /**
     * Helper para cores de status (Bootstrap 5)
     */
    public function getStatusColorAttribute(): string
    {
        return [
            'pending'   => 'amber-500',
            'approved'  => 'emerald-500',
            'rejected'  => 'rose-500',
            'delivered' => 'blue-500',
        ][$this->status] ?? 'slate-500';
    }

    /**
     * Relacionamentos
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InternalRequestItem::class);
    }

    /**
     * Helpers de Estado
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function canBeApprovedBy(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager']);
    }
}
