<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('area_id')->constrained('areas')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('quantity', 10, 3)->default(0);
            $table->string('unit', 20);
            $table->decimal('average_cost', 10, 2)->default(0)->comment('Custo médio ponderado');
            $table->timestamps();
            
            // Constraints
            $table->unique(['area_id', 'product_id'], 'uq_area_product');
            $table->index('company_id');
            $table->index(['area_id', 'quantity'], 'idx_area_quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('area_inventories');
    }
};
