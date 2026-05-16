<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\BelongsToCompany;

class Area extends Model
{
    use HasUuids, SoftDeletes, BelongsToCompany, HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'name',
        'description',
        'responsible',
        'budget',
        'code',
        'is_active',
    ];

    protected $casts = [
        'budget'    => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function internalRequests()
    {
        return $this->hasMany(InternalRequest::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Helpers ───────────────────────────────────────────────────────
    public function getUsersCountAttribute(): int
    {
        return $this->users()->count();
    }
}
