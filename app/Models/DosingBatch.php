<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DosingBatch extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'dosing_batches';
    
    protected $fillable = [
        'id', 'company_id', 'product_yield_id', 'source_stock_id', 'batch_number',
        'raw_quantity_kg', 'dosed_quantity_units', 'dosed_quantity_kg', 'waste_kg',
        'actual_yield', 'cost_per_unit', 'total_cost', 'notes', 'status',
        'processed_by', 'processed_at'
    ];
    
    protected $casts = [
        'raw_quantity_kg' => 'decimal:3',
        'dosed_quantity_units' => 'decimal:0',
        'dosed_quantity_kg' => 'decimal:3',
        'waste_kg' => 'decimal:3',
        'actual_yield' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'processed_at' => 'datetime',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function productYield()
    {
        return $this->belongsTo(ProductYield::class);
    }
    
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
    
    public function dosedStock()
    {
        return $this->hasOne(DosedStock::class);
    }

    /**
     * Gera número de lote automático
     */
    public static function generateBatchNumber(): string
    {
        return 'DOS-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    }
}
