<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DosedStock extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'dosed_stock';
    
    protected $fillable = [
        'id', 'company_id', 'product_yield_id', 'dosing_batch_id', 'operational_area_id',
        'quantity_units', 'quantity_kg', 'cost_per_unit', 'total_value',
        'expiry_date', 'is_active'
    ];
    
    protected $casts = [
        'quantity_units' => 'decimal:0',
        'quantity_kg' => 'decimal:3',
        'cost_per_unit' => 'decimal:2',
        'total_value' => 'decimal:2',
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
    
    public function dosingBatch()
    {
        return $this->belongsTo(DosingBatch::class);
    }
    
    public function operationalArea()
    {
        return $this->belongsTo(OperationalArea::class);
    }
}
