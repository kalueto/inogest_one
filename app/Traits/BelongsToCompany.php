<?php

namespace App\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * BELONGS TO COMPANY TRAIT — Inogest-One
 *
 * Aplica isolamento multi-tenant automático a qualquer Model.
 * NUNCA aplicar ao Model User (causa loop de autenticação).
 *
 * O que este Trait faz:
 * 1. Global Scope: filtra todos os SELECTs por company_id
 * 2. Boot creating: injeta company_id em todos os INSERTs
 * 3. Relacionamento: acesso via $model->company
 *
 * Dependência: TenantMiddleware deve ter corrido antes
 * para que app('current_company_id') esteja disponível.
 *
 * Models que usam este Trait:
 * Product, Invoice, InvoiceItem, Lot, Movement, Supplier,
 * SupplierHistory, Balance, CashBox, BalanceTransaction,
 * InternalRequest, InternalRequestItem
 */
trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $builder) {
            // Super admin should see all tenants
            if (auth()->check() && method_exists(auth()->user(), 'isSuperAdmin') && auth()->user()->isSuperAdmin()) {
                return;
            }

            $companyId = app()->bound('current_company_id') ? app('current_company_id') : null;
            if ($companyId) {
                $builder->where((new static)->getTable() . '.company_id', $companyId);
            }
        });

        static::creating(function ($model) {
            if (empty($model->company_id)) {
                // 1. Do container ou Sessão
                $companyId = app()->bound('current_company_id') ? app('current_company_id') : session('current_company_id');

                // 2. Do usuário autenticado (se não for Super Admin)
                if (!$companyId && auth()->check()) {
                    $user = auth()->user();
                    if (!method_exists($user, 'isSuperAdmin') || !$user->isSuperAdmin()) {
                        $companyId = $user->company_id ?? null;
                    } else {
                        // Fallback para Super Admin: primeira empresa disponível
                        $fallback = \App\Models\Company::first();
                        $companyId = $fallback?->id;
                    }
                }

                if (!$companyId) {
                    \Log::error('BelongsToCompany: Falha crítica na determinação do ID da Empresa', [
                        'model' => get_class($model),
                        'user_id' => auth()->id()
                    ]);
 
                    throw new \RuntimeException(
                        'Não foi possível determinar a Empresa (company_id) para este registo. ' .
                        'Certifique-se de que selecionou uma empresa ativa.'
                    );
                }
                $model->company_id = $companyId;
            }
        });
    }

    /**
     * Relacionamento com a Empresa.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
