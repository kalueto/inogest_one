<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('product_yield_id'); // A receita "pai" (ex: Prato Composto)
            $table->uuid('ingredient_product_yield_id'); // O componente (ex: Dose de Arroz)
            
            $table->decimal('quantity_units', 12, 3); // Quantidade necessária (ex: 1 dose)
            $table->decimal('quantity_grams', 12, 3)->nullable();
            $table->string('unit')->default('un');
            $table->decimal('cost_per_unit', 15, 2)->default(0);
            
            $table->timestamps();
            
            $table->foreign('product_yield_id')->references('id')->on('product_yields')->onDelete('cascade');
            $table->foreign('ingredient_product_yield_id')->references('id')->on('product_yields');
            
            $table->index(['product_yield_id', 'ingredient_product_yield_id'], 'recipe_ingredient_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
