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
        Schema::create('bom_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('bom_id');

            // Ligação ao produto do economato (pode ser null)
            $table->uuid('product_id')->nullable();
            // Nome do ingrediente como string (sempre preenchido)
            $table->string('product_name');

            // Dados da ficha técnica
            $table->decimal('quantity_used', 10, 3);
            // Qt usada (peso líquido = quantidade real consumida)

            $table->decimal('gross_weight', 10, 3)->default(0);
            // Peso bruto (antes de limpeza/descasque)

            $table->decimal('net_weight', 10, 3)->default(0);
            // Peso líquido (depois de limpeza)

            $table->string('unit', 10)->default('gr');
            // gr | ml | un | kg | l

            $table->decimal('fc', 8, 4)->default(1);
            // Factor de Conversão = peso_bruto / peso_liquido

            $table->decimal('unit_price', 12, 4)->default(0);
            // Preço unitário por gr/ml/un

            $table->decimal('total_cost', 12, 2)->default(0);
            // Custo total = quantity_used × unit_price

            $table->decimal('waste_percentage', 6, 2)->default(0);
            // Desperdício % = ((bruto - liquido) / bruto) × 100

            $table->decimal('yield_percentage', 6, 2)->default(100);
            // Rendimento % = (liquido / bruto) × 100

            $table->integer('sort_order')->default(0);
            // Ordem dos ingredientes

            $table->timestamps();

            $table->foreign('bom_id')
                  ->references('id')->on('bill_of_materials')
                  ->onDelete('cascade');
            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('product_id')
                  ->references('id')->on('products')
                  ->nullOnDelete();

            $table->index(['bom_id', 'sort_order']);
            $table->index(['company_id', 'product_id']);
            $table->index('product_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_items');
    }
};
