<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cash_box_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cash_box_id');
            $table->uuid('company_id');
            $table->enum('type', ['reforco', 'compra']);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('description')->nullable();
            $table->uuid('created_by');
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('cash_box_id')
                  ->references('id')->on('cash_boxes')
                  ->onDelete('cascade');
            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('restrict');

            $table->index(['cash_box_id', 'created_at']);
            $table->index(['company_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_box_transactions');
    }
};
