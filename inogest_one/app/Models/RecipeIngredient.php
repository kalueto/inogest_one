<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RecipeIngredient extends Model
{
    use HasUuids;
    
    protected $table = 'recipe_ingredients';
    
    protected $fillable = [
        'id', 'product_yield_id', 'ingredient_product_yield_id',
        'quantity_units', 'quantity_grams', 'unit', 'cost_per_unit'
    ];
    
    protected $casts = [
        'quantity_units' => 'decimal:3',
        'quantity_grams' => 'decimal:3',
        'cost_per_unit' => 'decimal:2',
    ];
    
    /**
     * A receita (prato) a que este ingrediente pertence
     */
    public function recipe()
    {
        return $this->belongsTo(ProductYield::class, 'product_yield_id');
    }
    
    /**
     * O produto de rendimento que actua como ingrediente
     */
    public function ingredient()
    {
        return $this->belongsTo(ProductYield::class, 'ingredient_product_yield_id');
    }
}
