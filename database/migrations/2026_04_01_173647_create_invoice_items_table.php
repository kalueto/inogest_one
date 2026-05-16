<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('product_name');
            $table->enum('category', [
                'Cozinha', 'Bar', 'Pastelaria', 'Padaria',
                'Serviços Gerais', 'Frete e Táxi', 'Outros',
            ])->default('Outros');
            $table->decimal('quantity', 12, 3);
            $table->string('unit')->nullable();
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->decimal('total_price', 12, 2)->nullable();
            $table->date('expiration_date')->nullable();
            $table->integer('minimum_stock')->nullable();
            $table->string('batch_code')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'invoice_id']);
            $table->index('product_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
