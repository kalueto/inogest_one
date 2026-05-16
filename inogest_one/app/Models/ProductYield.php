<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProductYield extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'product_yields';
    
    protected $fillable = [
        'id', 'company_id', 'base_id', 'product_name', 'product_name_dosed',
        'category', 'family', 'yield_percentage', 'portion_grams',
        'waste_percentage', 'unit', 'is_custom', 'is_active', 'created_by'
    ];
    
    protected $casts = [
        'yield_percentage' => 'decimal:2',
        'portion_grams' => 'decimal:0',
        'waste_percentage' => 'decimal:2',
        'is_custom' => 'boolean',
        'is_active' => 'boolean',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function base()
    {
        return $this->belongsTo(ProductYieldBase::class, 'base_id');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function dosingBatches()
    {
        return $this->hasMany(DosingBatch::class);
    }
    
    public function dosedStock()
    {
        return $this->hasMany(DosedStock::class);
    }
    
    public function productionMaps()
    {
        return $this->hasMany(ProductionMap::class);
    }

    public function ingredients()
    {
        return $this->hasMany(RecipeIngredient::class, 'product_yield_id');
    }

    /**
     * Calcula quantas doses por KG bruto
     */
    public function getDosesPerKgAttribute(): float
    {
        if ($this->portion_grams <= 0) return 0;
        return ($this->yield_percentage / 100) * (1000 / $this->portion_grams);
    }

    /**
     * Calcula KG bruto necessário para X doses
     */
    public function calculateRawKgNeeded(int $doses): float
    {
        if ($this->yield_percentage <= 0 || $this->portion_grams <= 0) return 0;
        $netKgNeeded = ($doses * $this->portion_grams) / 1000;
        return $netKgNeeded / ($this->yield_percentage / 100);
    }
}
