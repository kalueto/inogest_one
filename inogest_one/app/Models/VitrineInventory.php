<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToCompany;

class VitrineInventory extends Model
{
    use HasFactory, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'area_id',
        'product_id',
        'quantity',
        'unit',
        'average_cost',
        'sale_price',
        'sales_count',
        'total_sales_amount',
        'last_sale_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'average_cost' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'total_sales_amount' => 'decimal:2',
        'last_sale_at' => 'datetime',
    ];

    protected static function booted()
    {
        // Global scope to ensure multi-tenant isolation
        static::addGlobalScope('company_id', function ($query) {
            if (auth()->check() && auth()->user()->company_id) {
                $query->where('company_id', auth()->user()->company_id);
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function addStock(float $quantity, float $cost): void
    {
        $currentValue = $this->quantity * $this->average_cost;
        $addedValue = $quantity * $cost;
        $newQuantity = $this->quantity + $quantity;

        $this->quantity = $newQuantity;
        $this->average_cost = $newQuantity > 0 ? ($currentValue + $addedValue) / $newQuantity : 0;
        $this->save();
    }

    public function recordSale(float $quantity, float $salePrice): void
    {
        $this->quantity -= $quantity;
        $this->sales_count++;
        $this->total_sales_amount += $quantity * $salePrice;
        $this->last_sale_at = now();
        $this->save();
    }

    public function hasStock(float $quantity): bool
    {
        return $this->quantity >= $quantity;
    }

    public function scopeForCompany($query, string $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeForArea($query, string $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    public function scopeLowStock($query, float $threshold = 5)
    {
        return $query->where('quantity', '<=', $threshold);
    }

    public function scopeWithSales($query)
    {
        return $query->where('sales_count', '>', 0);
    }
}

