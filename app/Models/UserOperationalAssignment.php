<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserOperationalAssignment extends Model
{
    use HasUuids;
    
    protected $table = 'user_operational_assignments';
    
    protected $fillable = [
        'id', 'user_id', 'operational_profile_id', 'operational_area_id', 
        'is_primary', 'is_active', 'custom_config'
    ];
    
    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
        'custom_config' => 'array',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function operationalProfile(): BelongsTo
    {
        return $this->belongsTo(OperationalProfile::class);
    }
    
    public function operationalArea(): BelongsTo
    {
        return $this->belongsTo(OperationalArea::class);
    }
}
