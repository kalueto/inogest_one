<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            // Relacionamento com a Ficha Técnica
            $table->uuid('product_yield_id')->nullable()->after('product_name_raw');
            
            // Relacionamento com a Área Operacional (Produção)
            $table->uuid('operational_area_id')->nullable()->after('product_yield_id');
            
            // Dados da Integração
            $table->json('ingredients_consumed')->nullable()->after('operational_area_id');
            $table->decimal('real_cost', 15, 2)->nullable()->after('cost_amount');
            $table->boolean('stock_deducted')->default(false)->after('real_cost');
            $table->timestamp('deducted_at')->nullable()->after('stock_deducted');
            $table->text('deduction_errors')->nullable()->after('deducted_at');
            
            // Chaves Estrangeiras
            $table->foreign('product_yield_id')->references('id')->on('product_yields')->onDelete('set null');
            $table->foreign('operational_area_id')->references('id')->on('operational_areas')->onDelete('set null');
            
            // Índices para performance
            $table->index(['product_yield_id', 'stock_deducted']);
            $table->index('operational_area_id');
        });
    }

    public function down(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->dropForeign(['product_yield_id']);
            $table->dropForeign(['operational_area_id']);
            $table->dropColumn([
                'product_yield_id', 'operational_area_id', 'ingredients_consumed',
                'real_cost', 'stock_deducted', 'deducted_at', 'deduction_errors'
            ]);
        });
    }
};
