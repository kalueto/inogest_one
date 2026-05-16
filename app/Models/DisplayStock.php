<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DisplayStock extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'display_stocks';
    
    protected $fillable = [
        'id', 'company_id', 'product_yield_id', 'area', 'location',
        'quantity', 'unit_price', 'min_quantity', 'expiry_date', 'is_active'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:0',
        'unit_price' => 'decimal:2',
        'min_quantity' => 'decimal:0',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function productYield()
    {
        return $this->belongsTo(ProductYield::class);
    }
    
    public function transfers()
    {
        return $this->hasMany(DisplayTransfer::class);
    }
    
    public function shiftInventories()
    {
        return $this->hasMany(DisplayShiftInventory::class);
    }
    
    /**
     * Verifica se o stock está abaixo do mínimo
     */
    public function isBelowMinimum(): bool
    {
        return $this->quantity <= $this->min_quantity;
    }
    
    /**
     * Adiciona quantidade ao stock
     */
    public function addQuantity(float $quantity): void
    {
        $this->quantity += $quantity;
        $this->save();
    }
    
    /**
     * Remove quantidade do stock
     */
    public function removeQuantity(float $quantity): void
    {
        if ($this->quantity < $quantity) {
            throw new \Exception("Stock insuficiente na vitrine. Disponível: {$this->quantity}");
        }
        $this->quantity -= $quantity;
        $this->save();
    }
}
