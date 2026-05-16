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
        Schema::create('shift_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('user_id');
            $table->uuid('area_id')->nullable();
            
            $table->string('shift_name'); // Manhã, Tarde, Noite
            $table->date('shift_date');
            $table->string('responsible'); // Nome do responsável no momento
            
            $table->enum('status', ['aberto', 'fechado', 'validado'])->default('aberto');
            
            $table->decimal('total_sales_amount', 15, 2)->default(0);
            $table->decimal('total_deviation_amount', 15, 2)->default(0);
            
            $table->text('notes')->nullable();
            $table->uuid('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('area_id')->references('id')->on('areas');
            $table->foreign('validated_by')->references('id')->on('users');

            $table->index(['company_id', 'shift_date']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_inventories');
    }
};
