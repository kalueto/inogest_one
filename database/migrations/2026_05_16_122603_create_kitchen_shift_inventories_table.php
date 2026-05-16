<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kitchen_shift_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->date('shift_date');
            $table->enum('shift_type', ['morning', 'afternoon', 'night'])->default('morning');
            $table->uuid('chef_id')->nullable();              // Responsável pelo turno
            $table->json('found_products')->nullable();       // {product_id: quantity, cost}
            $table->json('produced_products')->nullable();    // Do DosingBatch no período
            $table->json('served_products')->nullable();      // Do SalesMirror no período
            $table->json('left_products')->nullable();        // O que sobrou no final
            $table->json('waste_products')->nullable();       // O que foi perdido
            $table->decimal('total_found_cost', 15, 2)->default(0);
            $table->decimal('total_produced_cost', 15, 2)->default(0);
            $table->decimal('total_served_cost', 15, 2)->default(0);
            $table->decimal('total_left_cost', 15, 2)->default(0);
            $table->decimal('total_waste_cost', 15, 2)->default(0);
            $table->decimal('calculated_consumption', 15, 2)->default(0);
            $table->enum('status', ['open', 'closed', 'audited'])->default('open');
            $table->text('notes')->nullable();
            $table->uuid('closed_by')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('chef_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('closed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['company_id', 'shift_date', 'shift_type']);
            $table->index(['company_id', 'status']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('kitchen_shift_inventories');
    }
};
