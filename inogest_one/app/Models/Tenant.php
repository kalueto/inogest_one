<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    /**
     * O Tenant é a raiz da nossa estrutura Multi-Tenant.
     * Usamos SoftDeletes para que, se a OKAL Solutions decidir cancelar, 
     * os dados não sejam apagados imediatamente (segurança jurídica).
     */
    use HasFactory, SoftDeletes;

    /**
     * Atributos preenchíveis.
     */
    protected $fillable = [
        'name',
        'slug',
        'nif',
        'plan',
        'plan_name',
        'plan_item_limit',
        'status',
        'subscription_ends_at',
        'trial_ends_at',
        'settings',
    ];

    /**
     * Conversão de tipos (Casts).
     */
    protected $casts = [
        'subscription_ends_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'settings' => 'array', 
    ];

    /**
     * Relacionamento: Uma Empresa possui muitos utilizadores (Staff).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relacionamento: Uma Empresa possui o seu próprio catálogo de produtos.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * NOVO Relacionamento: Uma Empresa possui as suas próprias faturas.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * NOVO Relacionamento: Uma Empresa possui todos os seus lotes de stock.
     */
    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }

    /**
     * NOVO Relacionamento: Histórico completo de movimentos da Empresa.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    /**
     * Helper de Negócio: Verifica se a subscrição está ativa e paga.
     * Útil para o Middleware bloquear o acesso se o pagamento falhar.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               ($this->subscription_ends_at === null || $this->subscription_ends_at->isFuture());
    }

    /**
     * Helper: Verifica se a empresa está no período de teste (Trial).
     */
    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }
}