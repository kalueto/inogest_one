<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vitrine_inventories', function (Blueprint $table) {
            $table->id();
            $table->uuid('company_id');
            $table->uuid('area_id');
            $table->uuid('product_id');
            $table->decimal('quantity', 10, 3)->default(0);
            $table->string('unit', 10);
            $table->decimal('average_cost', 10, 2)->default(0);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->integer('sales_count')->default(0);
            $table->decimal('total_sales_amount', 10, 2)->default(0);
            $table->timestamp('last_sale_at')->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('area_id')->references('id')->on('areas')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->unique(['company_id', 'area_id', 'product_id']);
            $table->index(['company_id', 'area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vitrine_inventories');
    }
};
