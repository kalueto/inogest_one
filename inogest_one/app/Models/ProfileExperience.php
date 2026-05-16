<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileExperience extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'id', 'operational_profile_id', 'type', 'key', 'label', 'icon', 
        'route', 'component', 'config', 'sort_order', 'is_visible'
    ];
    
    protected $casts = [
        'config' => 'array',
        'is_visible' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    public function operationalProfile(): BelongsTo
    {
        return $this->belongsTo(OperationalProfile::class);
    }
}
