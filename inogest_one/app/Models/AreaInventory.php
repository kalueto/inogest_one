<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class AreaInventory extends Model
{
    use HasFactory, HasUuids, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'area_id',
        'product_id',
        'quantity',
        'unit',
        'average_cost',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'average_cost' => 'decimal:2',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────
    
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────
    
    public function scopeByArea($query, string $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    public function scopeLowStock($query, float $threshold = 10)
    {
        return $query->where('quantity', '<=', $threshold);
    }

    public function scopeWithValue($query)
    {
        return $query->selectRaw('area_inventories.*, (quantity * average_cost) as total_value');
    }

    // ── Métodos de Negócio ────────────────────────────────────────────
    
    /**
     * Adiciona quantidade ao inventário da área.
     * Recalcula custo médio ponderado.
     */
    public function addStock(float $quantity, float $unitCost): void
    {
        $currentValue = $this->quantity * $this->average_cost;
        $addedValue = $quantity * $unitCost;
        $newQuantity = $this->quantity + $quantity;
        
        $this->average_cost = $newQuantity > 0 
            ? ($currentValue + $addedValue) / $newQuantity 
            : 0;
        
        $this->quantity = $newQuantity;
        $this->save();
    }

    /**
     * Remove quantidade do inventário da área.
     */
    public function removeStock(float $quantity): void
    {
        if ($this->quantity < $quantity) {
            throw new \Exception("Estoque insuficiente em {$this->area->name}. Disponível: {$this->quantity}, Solicitado: {$quantity}");
        }
        
        $this->decrement('quantity', $quantity);
    }

    /**
     * Verifica se há estoque suficiente.
     */
    public function hasStock(float $quantity): bool
    {
        return $this->quantity >= $quantity;
    }

    /**
     * Retorna valor total do item (quantidade × custo médio).
     */
    public function getTotalValueAttribute(): float
    {
        return round($this->quantity * $this->average_cost, 2);
    }

    /**
     * Verifica se está abaixo do estoque mínimo.
     */
    public function isLowStock(float $threshold = 10): bool
    {
        return $this->quantity <= $threshold;
    }
}
