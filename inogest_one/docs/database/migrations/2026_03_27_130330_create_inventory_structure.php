<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Catálogo de Produtos
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name')->index();
            $table->string('category', 50)->default('Outros')->index();
            $table->string('barcode')->unique()->nullable();
            $table->string('unit');
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('min_stock', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Cabeçalho das Faturas (Entradas)
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('supplier_name')->index();
            $table->string('document_number');
            $table->date('issue_date');
            $table->decimal('total_amount', 15, 2);
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 3. Lotes (O coração do stock e validade)
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->string('internal_code')->unique();
            $table->decimal('initial_quantity', 10, 2);
            $table->decimal('current_quantity', 10, 2);
            $table->decimal('unit_cost', 15, 2);
            $table->date('expiration_date')->nullable();
            $table->timestamps();
        });

        // 4. Histórico de Movimentações
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('lot_id')->nullable()->constrained();
            $table->string('type', 20)->index();
            $table->decimal('quantity', 10, 2);
            $table->decimal('balance_after', 10, 2);
            $table->string('reference')->nullable();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
        Schema::dropIfExists('lots');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('products');
    }
};