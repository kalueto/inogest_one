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
        Schema::table('informal_purchases', function (Blueprint $table) {
            $table->string('category', 100)->nullable()->after('product_name');
            $table->date('purchase_date')->nullable()->after('total_price');
            $table->date('expiry_date')->nullable()->after('purchase_date');
            $table->decimal('minimum_stock', 12, 3)->nullable()->after('expiry_date');
            $table->string('batch_code', 100)->nullable()->after('minimum_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informal_purchases', function (Blueprint $table) {
            $table->dropColumn(['category', 'purchase_date', 'expiry_date', 'minimum_stock', 'batch_code']);
        });
    }
};
