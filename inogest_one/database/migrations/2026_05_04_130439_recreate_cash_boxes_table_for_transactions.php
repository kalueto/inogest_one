<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('cash_boxes');
        
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');

            $table->date('date');
            $table->decimal('amount', 15, 2);
            $table->string('transaction_type'); // entrada | saida
            $table->string('description');
            $table->string('responsible')->nullable();
            $table->uuid('reference_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('restrict');

            $table->index(['company_id', 'date']);
            $table->index(['company_id', 'transaction_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_boxes');
    }
};
