<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Product extends Model
{
    use HasFactory, BelongsToCompany, HasUuids;

    protected $fillable = [
        'name',
        'category',
        'barcode',
        'unit',
        'unit_price',
        'min_stock',
        'is_active',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'min_stock' => 'decimal:2',
    ];

    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    /**
     * Ficha Técnica (BOM) vinculada a este produto transformado.
     */
    public function bom(): HasOne
    {
        return $this->hasOne(BillOfMaterials::class, 'product_id');
    }

    public function getStockAttribute(): float
    {
        return (float) ($this->attributes['lots_sum_current_quantity'] ?? $this->lots()->sum('current_quantity'));
    }

    public function getNeedsRestockAttribute(): bool
    {
        return $this->stock <= (float) $this->min_stock;
    }
}