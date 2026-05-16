<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperationalArea extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'id', 'company_id', 'slug', 'name', 'type', 'metadata', 'is_active'
    ];
    
    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];
    
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    
    public function assignments(): HasMany
    {
        return $this->hasMany(UserOperationalAssignment::class);
    }
}
