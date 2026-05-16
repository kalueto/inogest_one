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
        Schema::create('bill_of_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');
            $table->uuid('area_id')->nullable();
            // FK para área de produção responsável por este prato

            $table->string('name');
            // Ex: "Pica-pau bovino com batata Palha"

            $table->string('category')->nullable();
            // Ex: Grelhados, Petiscos, Sopas, Peixes, etc.

            $table->integer('portion_quantity')->default(1);
            // Quantidade de porções que a receita produz

            $table->decimal('total_cost', 15, 2)->default(0);
            // Custo total calculado automaticamente

            $table->decimal('selling_price', 15, 2)->nullable();
            // Preço de venda (para calcular margem)

            $table->text('preparation_method')->nullable();
            // Modo de preparo

            $table->date('recipe_date')->nullable();
            // Data da ficha técnica

            $table->string('version')->default('1.0');
            // Versão da receita (para histórico de alterações)

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('restrict');
            $table->foreign('area_id')
                  ->references('id')->on('areas')
                  ->nullOnDelete();

            $table->index(['company_id', 'is_active']);
            $table->index(['company_id', 'category']);
            $table->index(['company_id', 'area_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_of_materials');
    }
};
