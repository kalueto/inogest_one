<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('display_stocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('product_yield_id');              // Produto (da Camada 2)
            $table->string('area');                         // pastelaria, bar, padaria
            $table->string('location')->nullable();         // "Vitrine Central", "Geladeira Sul"
            $table->decimal('quantity', 12, 0)->default(0); // Quantidade actual na vitrine
            $table->decimal('unit_price', 15, 2);           // Preço de venda
            $table->decimal('min_quantity', 12, 0)->default(5); // Quantidade mínima (alerta)
            $table->date('expiry_date')->nullable();        // Data de validade
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_yield_id')->references('id')->on('product_yields');
            $table->index(['company_id', 'area']);
            $table->index(['company_id', 'is_active']);
            $table->unique(['company_id', 'product_yield_id', 'area', 'location'], 'display_stock_unique');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('display_stocks');
    }
};
