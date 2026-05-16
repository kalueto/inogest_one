<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('display_shift_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->date('shift_date');
            $table->enum('shift_type', ['morning', 'afternoon', 'night'])->default('morning');
            $table->string('area');                         // pastelaria, bar, padaria
            $table->uuid('operator_id')->nullable();        // Operador responsável
            $table->json('found_products')->nullable();     // Encontrados (início do turno)
            $table->json('restocked_products')->nullable(); // Reposições do turno (da Camada 2)
            $table->json('sold_products')->nullable();      // Vendidos (do POS/SalesMirror)
            $table->json('left_products')->nullable();      // Deixados (final do turno)
            $table->json('waste_products')->nullable();     // Perdas (validade, quebra)
            $table->decimal('total_found_cost', 15, 2)->default(0);
            $table->decimal('total_restocked_cost', 15, 2)->default(0);
            $table->decimal('total_sold_value', 15, 2)->default(0);  // Valor de VENDA
            $table->decimal('total_left_cost', 15, 2)->default(0);
            $table->decimal('total_waste_cost', 15, 2)->default(0);
            $table->decimal('expected_sales', 15, 2)->default(0);    // Calculado
            $table->decimal('registered_sales', 15, 2)->default(0);  // Do POS
            $table->decimal('divergence', 15, 2)->default(0);         // Diferença
            $table->enum('status', ['open', 'closed', 'audited'])->default('open');
            $table->text('notes')->nullable();
            $table->uuid('closed_by')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('operator_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('closed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['company_id', 'shift_date', 'shift_type', 'area']);
            $table->index(['company_id', 'status']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('display_shift_inventories');
    }
};
