<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shift_inventory_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('shift_inventory_id')->index();
            $table->uuid('product_id')->index();
            
            // Quantidades de inventário
            $table->decimal('expected_quantity', 15, 2); // O que deveria haver
            $table->decimal('physical_quantity', 15, 2); // O que foi contado
            $table->decimal('deviation_quantity', 15, 2)->nullable(); // physical - expected
            $table->decimal('deviation_value', 15, 2)->nullable(); // deviation_quantity * unit_cost
            
            // Auditoria
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('shift_inventory_id')->references('id')->on('shift_inventories')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products');
            
            // Índices para performance
            $table->index(['company_id', 'shift_inventory_id']);
            $table->index(['shift_inventory_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_inventory_items');
    }
};
