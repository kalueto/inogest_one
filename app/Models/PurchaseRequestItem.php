<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseRequestItem extends Model
{
    use HasFactory, HasUuids, BelongsToCompany;

    protected $fillable = [
        'purchase_request_id',
        'product_id',
        'quantity',
        'last_price',
        'subtotal_estimado',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'last_price' => 'decimal:2',
        'subtotal_estimado' => 'decimal:2',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    /**
     * Calcular subtotal baseado em quantidade e preço
     */
    public function calculateSubtotal(): float
    {
        return (float) $this->quantity * (float) $this->last_price;
    }

    /**
     * Atualizar subtotal e salvar
     */
    public function updateSubtotal(): void
    {
        $this->subtotal_estimado = $this->calculateSubtotal();
        $this->save();
    }

    /**
     * Boot do model para calcular subtotal automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            // Calcular subtotal antes de salvar
            $item->subtotal_estimado = $item->calculateSubtotal();
        });

        static::saved(function ($item) {
            // Recalcular total da requisição após salvar item
            $item->purchaseRequest?->recalcularTotal();
        });

        static::deleted(function ($item) {
            // Recalcular total da requisição após deletar item
            $item->purchaseRequest?->recalcularTotal();
        });
    }
}
