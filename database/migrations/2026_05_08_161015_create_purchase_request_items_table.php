<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_request_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('purchase_request_id')->constrained('purchase_requests')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            
            $table->decimal('quantity', 10, 2);
            $table->decimal('last_price', 15, 2)->default(0)->comment('Preço capturado no momento do pedido');
            $table->decimal('subtotal_estimado', 15, 2)->default(0);
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Índices para performance
            $table->index(['company_id', 'purchase_request_id']);
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_request_items');
    }
};
