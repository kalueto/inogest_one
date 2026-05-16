<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProductionMap extends Model
{
    use HasUuids;
    
    protected $table = 'production_maps';
    
    protected $fillable = [
        'id', 'company_id', 'production_date', 'shift', 'product_yield_id',
        'planned_units', 'stock_available_units', 'units_to_dose', 'raw_kg_to_request',
        'actual_units', 'waste_units', 'waste_kg', 'waste_reason', 'observations',
        'status', 'planned_by', 'executed_by'
    ];
    
    protected $casts = [
        'production_date' => 'date',
        'planned_units' => 'integer',
        'stock_available_units' => 'integer',
        'units_to_dose' => 'integer',
        'raw_kg_to_request' => 'decimal:3',
        'actual_units' => 'integer',
        'waste_units' => 'integer',
        'waste_kg' => 'decimal:3',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function productYield()
    {
        return $this->belongsTo(ProductYield::class);
    }
    
    public function plannedBy()
    {
        return $this->belongsTo(User::class, 'planned_by');
    }
    
    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }
}
