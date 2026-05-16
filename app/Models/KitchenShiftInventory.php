<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class KitchenShiftInventory extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'kitchen_shift_inventories';
    
    protected $fillable = [
        'id', 'company_id', 'shift_date', 'shift_type', 'chef_id',
        'found_products', 'produced_products', 'served_products',
        'left_products', 'waste_products',
        'total_found_cost', 'total_produced_cost', 'total_served_cost',
        'total_left_cost', 'total_waste_cost', 'calculated_consumption',
        'status', 'notes', 'closed_by', 'closed_at'
    ];
    
    protected $casts = [
        'shift_date' => 'date',
        'found_products' => 'array',
        'produced_products' => 'array',
        'served_products' => 'array',
        'left_products' => 'array',
        'waste_products' => 'array',
        'total_found_cost' => 'decimal:2',
        'total_produced_cost' => 'decimal:2',
        'total_served_cost' => 'decimal:2',
        'total_left_cost' => 'decimal:2',
        'total_waste_cost' => 'decimal:2',
        'calculated_consumption' => 'decimal:2',
        'closed_at' => 'datetime',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function chef()
    {
        return $this->belongsTo(User::class, 'chef_id');
    }
    
    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
    
    /**
     * Calcula o consumo baseado nos valores registados
     * Fórmula: Consumo = (Encontrados + Produzidos) - (Servidos + Deixados + Desperdício)
     */
    public function calculateConsumption(): float
    {
        return ($this->total_found_cost + $this->total_produced_cost) 
            - ($this->total_served_cost + $this->total_left_cost + $this->total_waste_cost);
    }
    
    /**
     * Verifica se o consumo calculado bate com o esperado
     */
    public function isBalanced(float $tolerance = 0.01): bool
    {
        $calculated = $this->calculateConsumption();
        return abs($calculated - $this->calculated_consumption) <= $tolerance;
    }
    
    /**
     * Retorna a divergência (se houver)
     */
    public function getDivergence(): float
    {
        return $this->calculateConsumption() - $this->calculated_consumption;
    }
}
