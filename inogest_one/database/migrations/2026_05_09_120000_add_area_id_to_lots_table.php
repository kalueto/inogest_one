<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->foreignUuid('area_id')->nullable()->after('product_id')->constrained('areas')->nullOnDelete();
            $table->index(['area_id', 'product_id'], 'idx_lots_area_product');
        });
    }

    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropIndex('idx_lots_area_product');
            $table->dropColumn('area_id');
        });
    }
};
