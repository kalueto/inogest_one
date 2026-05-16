<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ProductYieldBase extends Model
{
    use HasUuids;
    
    protected $table = 'product_yields_base';
    
    protected $fillable = [
        'id', 'product_name', 'product_name_dosed', 'category', 'family',
        'default_yield', 'default_portion_grams', 'default_waste_percentage',
        'unit', 'suggested_cut', 'notes', 'is_active', 'sort_order'
    ];
    
    protected $casts = [
        'default_yield' => 'decimal:2',
        'default_portion_grams' => 'decimal:0',
        'default_waste_percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];
    
    public function yields()
    {
        return $this->hasMany(ProductYield::class, 'base_id');
    }
}
