<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Movement extends Model
{
    use HasFactory, BelongsToCompany, HasUuids;

    // Tipos de movimento
    const TYPE_ENTRY = 'entrada';
    const TYPE_EXIT = 'saida';
    const TYPE_ADJUSTMENT = 'ajuste';
    const TYPE_TRANSFER = 'transferencia';
    const TYPE_LOSS = 'perda';

    protected $fillable = [
        'product_id', 
        'lot_id', 
        'type', 
        'quantity', 
        'unit_price',
        'total',
        'balance_after', 
        'area_id',  // FK para areas (novo)
        'area',     // String deprecated (manter temporariamente)
        'reference', 
        'approved_by',
        'user_id',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    // --- Relacionamentos ---

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    // --- Scopes ---

    public function scopeEntries($query)
    {
        return $query->where('type', self::TYPE_ENTRY);
    }

    public function scopeExits($query)
    {
        return $query->where('type', self::TYPE_EXIT);
    }

    public function scopeAdjustments($query)
    {
        return $query->where('type', self::TYPE_ADJUSTMENT);
    }

    public function scopeByArea($query, $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    public function scopeByPeriod($query, ?string $from, ?string $to)
    {
        return $query
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to));
    }

    // --- Métodos de Instância ---

    /**
     * Verificar se é uma entrada
     */
    public function isEntry(): bool
    {
        return $this->type === self::TYPE_ENTRY;
    }

    /**
     * Verificar se é uma saída
     */
    public function isExit(): bool
    {
        return $this->type === self::TYPE_EXIT;
    }

    /**
     * Verificar se é um ajuste
     */
    public function isAdjustment(): bool
    {
        return $this->type === self::TYPE_ADJUSTMENT;
    }

    /**
     * Calcular total baseado em quantidade e preço unitário
     */
    public function calculateTotal(): float
    {
        return (float) $this->quantity * (float) $this->unit_price;
    }

    /**
     * Obter label do tipo de movimento
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            self::TYPE_ENTRY => 'Entrada',
            self::TYPE_EXIT => 'Saída',
            self::TYPE_ADJUSTMENT => 'Ajuste',
            self::TYPE_TRANSFER => 'Transferência',
            self::TYPE_LOSS => 'Perda',
            default => 'Desconhecido',
        };
    }

    /**
     * Obter cor do badge baseado no tipo
     */
    public function getTypeBadgeColor(): string
    {
        return match($this->type) {
            self::TYPE_ENTRY => 'green',
            self::TYPE_EXIT => 'red',
            self::TYPE_ADJUSTMENT => 'yellow',
            self::TYPE_TRANSFER => 'blue',
            self::TYPE_LOSS => 'orange',
            default => 'gray',
        };
    }
}
