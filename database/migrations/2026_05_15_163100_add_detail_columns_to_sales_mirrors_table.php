<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->string('product_code')->nullable()->after('product_id');
            $table->decimal('unit_price', 15, 2)->default(0)->after('amount');
            $table->decimal('discount_amount', 15, 2)->default(0)->after('unit_price');
            $table->decimal('cost_amount', 15, 2)->default(0)->after('discount_amount');
            $table->decimal('profit_amount', 15, 2)->default(0)->after('cost_amount');
            $table->decimal('cost_margin', 8, 2)->default(0)->after('profit_amount');
            $table->decimal('profit_margin', 8, 2)->default(0)->after('cost_margin');
            $table->string('channel')->nullable()->after('profit_margin');
            $table->uuid('import_log_id')->nullable()->after('import_source');
            
            $table->foreign('import_log_id')->references('id')->on('sales_import_logs');
        });
    }

    public function down(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->dropForeign(['import_log_id']);
            $table->dropColumn([
                'product_code', 'unit_price', 'discount_amount', 'cost_amount', 
                'profit_amount', 'cost_margin', 'profit_margin', 'channel', 'import_log_id'
            ]);
        });
    }
};
