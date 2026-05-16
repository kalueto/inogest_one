<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    /**
     * O "boot" do Trait. 
     * O Laravel executa isto automaticamente em todos os Models que usarem este Trait.
     */
    protected static function bootBelongsToTenant()
    {
        // 1. EVENTO: Ao criar um registo (Produto, Factura, etc.)
        // Injeta automaticamente o ID da empresa que está na sessão.
        static::creating(function ($model) {
            if (session()->has('tenant_id')) {
                $model->tenant_id = session('tenant_id');
            }
        });

        // 2. ESCOPO GLOBAL: Em todos os SELECTs (Consultas)
        // Adiciona um filtro invisível "WHERE tenant_id = X"
        static::addGlobalScope('tenant_id', function (Builder $builder) {
            if (session()->has('tenant_id')) {
                $builder->where('tenant_id', session('tenant_id'));
            }
        });
    }

    /**
     * Relacionamento Inverso.
     * Permite fazer: $produto->tenant->name para saber o dono do item.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}