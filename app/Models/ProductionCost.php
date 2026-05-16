<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProductionCost extends Model
{
    use HasUuids;
    
    protected $table = 'production_costs';
    
    protected $fillable = [
        'id', 'company_id', 'production_date', 'product_yield_id',
        'units_produced', 'units_sold', 'units_wasted',
        'cost_per_unit', 'total_cost', 'total_waste_cost',
        'suggested_price', 'actual_margin'
    ];
    
    protected $casts = [
        'production_date' => 'date',
        'units_produced' => 'integer',
        'units_sold' => 'integer',
        'units_wasted' => 'integer',
        'cost_per_unit' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'total_waste_cost' => 'decimal:2',
        'suggested_price' => 'decimal:2',
        'actual_margin' => 'decimal:2',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function productYield()
    {
        return $this->belongsTo(ProductYield::class);
    }
}
