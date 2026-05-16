<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperationalProfile extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $fillable = [
        'id', 'slug', 'name', 'description', 'icon', 'color', 'config', 'is_active', 'sort_order', 'dashboard_type', 'is_system'
    ];
    
    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'is_system' => 'boolean',
    ];
    
    public function experiences(): HasMany
    {
        return $this->hasMany(ProfileExperience::class)->orderBy('sort_order');
    }
    
    public function dashboards(): HasMany
    {
        return $this->experiences()->where('type', 'dashboard');
    }
    
    public function menus(): HasMany
    {
        return $this->experiences()->where('type', 'menu');
    }
    
    public function widgets(): HasMany
    {
        return $this->experiences()->where('type', 'widget');
    }
    
    public function kpis(): HasMany
    {
        return $this->experiences()->where('type', 'kpi');
    }
    
    public function shortcuts(): HasMany
    {
        return $this->experiences()->where('type', 'shortcut');
    }
    
    public function assignments(): HasMany
    {
        return $this->hasMany(UserOperationalAssignment::class);
    }
    
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_operational_assignments', 'operational_profile_id', 'user_id')
                    ->withPivot('operational_area_id', 'is_primary', 'is_active')
                    ->withTimestamps();
    }

    /**
     * Retorna a configuração operacional completa deste perfil.
     * Fallback para config/operational_profiles.php se o banco estiver vazio.
     */
    public function getSystemConfig(?string $key = null): mixed
    {
        $config = config("operational_profiles.profiles.{$this->slug}", []);

        if ($key) {
            return $config[$key] ?? null;
        }

        return $config;
    }
}
