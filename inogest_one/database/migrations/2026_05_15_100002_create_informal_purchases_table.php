<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('informal_purchases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cash_box_id');
            $table->uuid('transaction_id');
            $table->uuid('company_id');
            $table->string('product_name');
            $table->decimal('quantity', 12, 3);
            $table->string('unit');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->string('supplier')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by');
            $table->timestamps();

            $table->foreign('cash_box_id')
                  ->references('id')->on('cash_boxes')
                  ->onDelete('cascade');
            $table->foreign('transaction_id')
                  ->references('id')->on('cash_box_transactions')
                  ->onDelete('cascade');
            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('restrict');

            $table->index(['cash_box_id', 'created_at']);
            $table->index(['company_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informal_purchases');
    }
};
