<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Remover tabelas na ordem inversa de dependência
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('movements');
        Schema::dropIfExists('lots');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('products');
        Schema::enableForeignKeyConstraints();

        // 2. Products (UUID)
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->string('name');
            $table->string('category')->default('Outros');
            $table->string('barcode')->nullable();
            $table->string('unit')->default('Un');
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('min_stock', 15, 3)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });

        // 3. Invoices (UUID)
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('supplier_id')->nullable();
            $table->string('invoice_number');
            $table->date('issue_date');
            $table->date('purchase_date')->nullable();
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->string('status')->default('DRAFT');
            $table->text('notes')->nullable();
            $table->uuid('created_by');
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });

        // 4. Invoice Items (UUID)
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('invoice_id');
            $table->string('product_name');
            $table->decimal('quantity', 15, 3);
            $table->string('unit')->default('Un');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
            
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
        });

        // 5. Lots (UUID)
        Schema::create('lots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('invoice_id');
            $table->uuid('product_id');
            $table->string('internal_code')->unique();
            $table->decimal('initial_quantity', 15, 3);
            $table->decimal('current_quantity', 15, 3);
            $table->decimal('unit_cost', 15, 2);
            $table->date('expiration_date')->nullable();
            $table->timestamps();
            
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });

        // 6. Movements (UUID)
        Schema::create('movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('product_id');
            $table->uuid('lot_id')->nullable();
            $table->string('type')->index();
            $table->decimal('quantity', 15, 3);
            $table->decimal('balance_after', 15, 3);
            $table->string('reference')->nullable();
            $table->uuid('user_id')->nullable();
            $table->timestamps();
            
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
        Schema::dropIfExists('lots');
        // ...
    }
};
