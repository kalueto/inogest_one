<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use HasFactory, HasUuids, BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'area_id',
        'user_id',
        'status',
        'total_estimado',
        'observacoes',
    ];

    protected $casts = [
        'total_estimado' => 'decimal:2',
    ];

    // Status disponíveis
    const STATUS_PENDENTE = 'pendente';
    const STATUS_VALIDADO = 'validado';
    const STATUS_REJEITADO = 'rejeitado';
    const STATUS_EM_PLANO = 'em_plano';

    // ── Relacionamentos ───────────────────────────────────────────────

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function purchasePlans(): BelongsToMany
    {
        return $this->belongsToMany(
            PurchasePlan::class,
            'purchase_plan_requests',
            'purchase_request_id',
            'purchase_plan_id'
        )->withTimestamps();
    }

    // ── Scopes ────────────────────────────────────────────────────────

    public function scopePendente($query)
    {
        return $query->where('status', self::STATUS_PENDENTE);
    }

    public function scopeValidado($query)
    {
        return $query->where('status', self::STATUS_VALIDADO);
    }

    public function scopeByArea($query, $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public function isPendente(): bool
    {
        return $this->status === self::STATUS_PENDENTE;
    }

    public function isValidado(): bool
    {
        return $this->status === self::STATUS_VALIDADO;
    }

    public function isRejeitado(): bool
    {
        return $this->status === self::STATUS_REJEITADO;
    }

    public function isEmPlano(): bool
    {
        return $this->status === self::STATUS_EM_PLANO;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDENTE => 'Pendente',
            self::STATUS_VALIDADO => 'Validado',
            self::STATUS_REJEITADO => 'Rejeitado',
            self::STATUS_EM_PLANO => 'Em Plano',
            default => 'Desconhecido',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDENTE => 'warning',
            self::STATUS_VALIDADO => 'success',
            self::STATUS_REJEITADO => 'danger',
            self::STATUS_EM_PLANO => 'info',
            default => 'secondary',
        };
    }

    /**
     * Recalcular total estimado baseado nos itens
     */
    public function recalcularTotal(): void
    {
        $this->total_estimado = $this->items()->sum('subtotal_estimado');
        $this->save();
    }
}
