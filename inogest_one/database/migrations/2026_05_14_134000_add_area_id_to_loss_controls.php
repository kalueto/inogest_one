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
        Schema::table('loss_controls', function (Blueprint $table) {
            $table->foreignUuid('area_id')
                  ->nullable()
                  ->after('product_id')
                  ->constrained('areas')
                  ->nullOnDelete();
            
            $table->index(['company_id', 'area_id', 'date_occurrence']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loss_controls', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropIndex(['company_id', 'area_id', 'date_occurrence']);
            $table->dropColumn('area_id');
        });
    }
};
