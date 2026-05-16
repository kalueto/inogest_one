<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DisplayShiftInventory extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'display_shift_inventories';
    
    protected $fillable = [
        'id', 'company_id', 'shift_date', 'shift_type', 'area', 'operator_id',
        'found_products', 'restocked_products', 'sold_products',
        'left_products', 'waste_products',
        'total_found_cost', 'total_restocked_cost', 'total_sold_value',
        'total_left_cost', 'total_waste_cost',
        'expected_sales', 'registered_sales', 'divergence',
        'status', 'notes', 'closed_by', 'closed_at'
    ];
    
    protected $casts = [
        'shift_date' => 'date',
        'found_products' => 'array',
        'restocked_products' => 'array',
        'sold_products' => 'array',
        'left_products' => 'array',
        'waste_products' => 'array',
        'total_found_cost' => 'decimal:2',
        'total_restocked_cost' => 'decimal:2',
        'total_sold_value' => 'decimal:2',
        'total_left_cost' => 'decimal:2',
        'total_waste_cost' => 'decimal:2',
        'expected_sales' => 'decimal:2',
        'registered_sales' => 'decimal:2',
        'divergence' => 'decimal:2',
        'closed_at' => 'datetime',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
    
    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
    
    /**
     * Calcula as vendas esperadas baseado no inventário
     * Fórmula: (Encontrados + Reposições) - (Deixados + Perdas)
     */
    public function calculateExpectedSales(): float
    {
        $totalAvailable = $this->total_found_cost + $this->total_restocked_cost;
        $totalRemaining = $this->total_left_cost + $this->total_waste_cost;
        return $totalAvailable - $totalRemaining;
    }
    
    /**
     * Calcula a divergência entre vendas esperadas e registadas
     */
    public function calculateDivergence(): float
    {
        return $this->registered_sales - $this->calculateExpectedSales();
    }
    
    /**
     * Verifica se há divergência significativa
     */
    public function hasDivergence(float $tolerance = 100): bool
    {
        return abs($this->divergence) > $tolerance;
    }
}
