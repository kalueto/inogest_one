<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->timestamp('processed_at')->nullable()->after('deleted_at');
            $table->boolean('inventory_processed')->default(false)->after('processed_at');
            $table->string('processing_hash')->nullable()->after('inventory_processed');
            $table->string('processing_operator')->nullable()->after('processing_hash');
            $table->string('processing_origin')->nullable()->after('processing_operator');

            $table->index(['company_id','inventory_processed']);
        });
    }

    public function down(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->dropIndex(['company_id','inventory_processed']);
            $table->dropColumn(['processed_at','inventory_processed','processing_hash','processing_operator','processing_origin']);
        });
    }
};
