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
        Schema::create('loss_controls', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('user_id'); // Quem registou a perda
            $table->uuid('product_id'); // Produto perdido
            
            $table->decimal('quantity', 15, 2);
            $table->decimal('unit_cost', 15, 2); // Custo unitário no momento do abate
            $table->decimal('total_loss_value', 15, 2); // quantity * unit_cost
            
            $table->string('reason'); // Estrago, Roubo, Validade, Outro
            $table->text('notes')->nullable();
            
            $table->date('date_occurrence');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('product_id')->references('id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loss_controls');
    }
};
