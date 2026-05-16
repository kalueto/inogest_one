<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * COMPANY — Entidade raiz do sistema multi-tenant.
 *
 * Esta é a ÚNICA entidade que representa uma empresa/tenant.
 * Todos os outros Models têm company_id via BelongsToCompany Trait.
 *
 * Relação com Users: uma Company tem muitos Users.
 * O TenantMiddleware injeta o ID desta entidade em cada request.
 */
class Company extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'nif',
        'email',
        'phone',
        'address',
        'logo',
        'plan',
        'plan_name',
        'plan_item_limit',
        'status',
        'is_active',
        'subscription_ends_at',
        'trial_ends_at',
        'settings',
    ];

    protected $casts = [
        'settings'             => 'array',
        'subscription_ends_at' => 'datetime',
        'trial_ends_at'        => 'datetime',
        'is_active'            => 'boolean',
    ];

    // â”€â”€â”€ Relacionamentos â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(CompanySubscription::class)->orderBy('created_at', 'desc');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    // â”€â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial'
            && $this->trial_ends_at?->isFuture();
    }
}
