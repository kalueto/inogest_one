<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('display_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('dosed_stock_id');                 // Origem (Camada 2)
            $table->uuid('display_stock_id');               // Destino (Camada 3)
            $table->decimal('quantity', 12, 0);             // Quantidade transferida
            $table->decimal('unit_cost', 15, 2);            // Custo unitário (da Camada 2)
            $table->decimal('total_cost', 15, 2);           // Custo total
            $table->uuid('transferred_by');
            $table->text('reason')->nullable();
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('dosed_stock_id')->references('id')->on('dosed_stock');
            $table->foreign('display_stock_id')->references('id')->on('display_stocks');
            $table->foreign('transferred_by')->references('id')->on('users');
            $table->index(['company_id', 'created_at']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('display_transfers');
    }
};
