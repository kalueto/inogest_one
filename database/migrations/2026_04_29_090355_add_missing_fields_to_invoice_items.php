<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            // Adicionando campos em falta para integridade do inventário
            $table->string('category')->nullable()->after('product_name');
            $table->date('expiration_date')->nullable()->after('total_price');
            $table->decimal('minimum_stock', 15, 3)->default(0)->after('expiration_date');
            $table->string('batch_code')->nullable()->after('minimum_stock');
            
            // Índice para performance em relatórios por categoria
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn(['category', 'expiration_date', 'minimum_stock', 'batch_code']);
        });
    }
};
