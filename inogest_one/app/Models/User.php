<?php

namespace App\Models;

// Removido o BelongsToCompany daqui para evitar a recursão infinita no auth()
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'role_id',
        'role',
        'profile_id',
        'operational_profile_id',
        'area_id',
        'phone',
        'position',
        'department',
        'permissions',
        'is_active',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'permissions'       => 'array',
        'is_active'         => 'boolean',
    ];

    // --- Relacionamentos ---

    /**
     * O utilizador pertence a uma Empresa (Company).
     * Definimos manualmente para evitar o Global Scope do Trait BelongsToCompany.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Role Global — controla a AUTORIDADE organizacional do utilizador.
     */
    public function roleGlobal(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Perfil Operacional — controla a EXPERIÊNCIA do utilizador
     * (dashboard, sidebar, widgets). Não confundir com Role (Autoridade).
     */
    public function operationalProfile(): BelongsTo
    {
        return $this->belongsTo(OperationalProfile::class);
    }

    /**
     * Get all operational profiles assigned to this user
     */
    public function operationalProfiles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(OperationalProfile::class, 'user_operational_assignments')
                    ->withPivot('operational_area_id', 'is_primary', 'is_active', 'custom_config')
                    ->withTimestamps();
    }
    
    /**
     * Get all active operational assignments
     */
    public function operationalAssignments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserOperationalAssignment::class)->where('is_active', true);
    }

    /**
     * Get the primary operational profile of this user
     */
    public function getPrimaryOperationalProfile(): ?OperationalProfile
    {
        $assignment = $this->operationalAssignments()
            ->where('is_primary', true)
            ->first();
            
        return $assignment?->operationalProfile;
    }

    /**
     * Get the slug of the current or primary operational profile.
     */
    public function operationalProfileSlug(): ?string
    {
        // First try the primary assignment
        $primary = $this->getPrimaryOperationalProfile();
        if ($primary) {
            return $primary->slug;
        }

        // Fallback to direct relationship if set
        if ($this->relationLoaded('operationalProfile') || $this->operational_profile_id) {
            return $this->operationalProfile?->slug;
        }

        return null;
    }
    
    /**
     * Get current operational area (from primary profile)
     */
    public function getCurrentOperationalArea(): ?OperationalArea
    {
        $assignment = $this->operationalAssignments()
            ->where('is_primary', true)
            ->first();
            
        return $assignment?->operationalArea;
    }
    
    /**
     * Switch primary operational profile
     */
    public function switchOperationalProfile(string $profileId, ?string $areaId = null): bool
    {
        // Desmarcar todos como primary
        $this->operationalAssignments()->update(['is_primary' => false]);
        
        // Activar novo primary
        $assignment = $this->operationalAssignments()
            ->where('operational_profile_id', $profileId)
            ->first();
            
        if (!$assignment) {
            $assignment = UserOperationalAssignment::create([
                'user_id' => $this->id,
                'operational_profile_id' => $profileId,
                'operational_area_id' => $areaId,
                'is_primary' => true,
                'is_active' => true,
            ]);
        } else {
            $assignment->update([
                'is_primary' => true,
                'operational_area_id' => $areaId ?? $assignment->operational_area_id,
            ]);
        }
        
        // Atualizar sessão
        session(['current_operational_profile' => $profileId]);
        session(['current_operational_area' => $areaId]);
        
        return true;
    }
    
    /**
     * Get dashboard components for current operational profile
     */
    public function getDashboardComponents(): array
    {
        $profile = $this->getPrimaryOperationalProfile();
        
        if (!$profile) {
            return [];
        }
        
        return $profile->dashboards()
            ->where('is_visible', true)
            ->get()
            ->toArray();
    }
    
    /**
     * Get menu items for current operational profile
     */
    public function getMenuItems(): array
    {
        $profile = $this->getPrimaryOperationalProfile();
        
        if (!$profile) {
            return [];
        }
        
        return $profile->menus()
            ->where('is_visible', true)
            ->get()
            ->toArray();
    }
    
    /**
     * Get KPIs for current operational profile
     */
    public function getKPIs(): array
    {
        $profile = $this->getPrimaryOperationalProfile();
        
        if (!$profile) {
            return [];
        }
        
        return $profile->kpis()
            ->where('is_visible', true)
            ->get()
            ->toArray();
    }
    
    /**
     * Check if user has a specific operational profile or any active profile.
     */
    public function hasOperationalProfile(?string $slug = null): bool
    {
        $query = $this->operationalProfiles()->wherePivot('is_active', true);
        
        if ($slug) {
            return $query->where('slug', $slug)->exists();
        }

        return $this->operational_profile_id !== null || $query->exists();
    }

    // --- Helpers ---

    /**
     * Verifica se o utilizador tem uma permissão.
     * Permissões do user sobrepõem as do perfil.
     * Super Admin e PCA têm sempre autoridade máxima.
     */
    public function hasPermission(string $permission): bool
    {
        // Super Admin e PCA têm acesso total via enum
        if ($this->hierarchyLevel() >= \App\Enums\RoleLevel::PCA->value) {
            return true;
        }

        // Verifica permissões específicas do user
        $userPerms = $this->permissions ?? [];
        if (in_array($permission, $userPerms)) {
            return true;
        }

        // Verifica permissões do perfil associado
        if ($this->profile) {
            return $this->profile->hasPermission($permission);
        }

        return false;
    }

    /**
     * Verifica se o utilizador tem autoridade para uma capability específica.
     */
    public function hasCapability(string $capability): bool
    {
        $cap = \App\Models\RoleCapability::findByCapability($capability);
        
        if (!$cap) {
            return false;
        }

        return $cap->isAllowedFor($this->hierarchyLevel());
    }

    /**
     * Retorna o nível de hierarquia actual do utilizador.
     */
    public function hierarchyLevel(): int
    {
        if ($this->roleGlobal) {
            return $this->roleGlobal->hierarchy_level;
        }

        // Fallback temporário para string role via Enum
        return match ($this->role) {
            'super_admin'  => \App\Enums\RoleLevel::SUPER_ADMIN->value,
            'pca'          => \App\Enums\RoleLevel::PCA->value,
            'admin'        => \App\Enums\RoleLevel::DIRECTOR->value,
            'gestor'       => \App\Enums\RoleLevel::GESTOR->value,
            'supervisor'   => \App\Enums\RoleLevel::SUPERVISOR->value,
            'operador'     => \App\Enums\RoleLevel::OPERADOR->value,
            'auditor'      => \App\Enums\RoleLevel::AUDITOR->value,
            'visualizador' => \App\Enums\RoleLevel::VISUALIZADOR->value,
            default        => \App\Enums\RoleLevel::PUBLIC->value,
        };
    }

    public function isAdmin(): bool
    {
        return $this->hierarchyLevel() >= \App\Enums\RoleLevel::DIRECTOR->value;
    }

    public function isManager(): bool
    {
        return $this->hierarchyLevel() >= \App\Enums\RoleLevel::GESTOR->value;
    }

    public function isGestor(): bool
    {
        return $this->hierarchyLevel() >= \App\Enums\RoleLevel::GESTOR->value;
    }

    public function canManageInvoices(): bool
    {
        return $this->isManager();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hierarchyLevel() >= \App\Enums\RoleLevel::SUPER_ADMIN->value;
    }

    public function getRoleLabel(): string
    {
        if ($this->roleGlobal) {
            return $this->roleGlobal->name;
        }

        return match ($this->role) {
            'admin'        => 'Administrador',
            'gestor'       => 'Gestor',
            'operador'     => 'Operador',
            'visualizador' => 'Visualizador',
            'super_admin'  => 'Super Admin',
            'pca'          => 'PCA',
            default        => $this->role,
        };
    }

    public function getStatusLabel(): string
    {
        return $this->is_active ? 'Ativo' : 'Inativo';
    }

    /**
     * Ensure user always has company_id unless super admin.
     */
    public function belongsToCompanyStrict(): bool
    {
        return $this->isSuperAdmin() ? true : !empty($this->company_id);
    }
}