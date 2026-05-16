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
        Schema::table('invoices', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('movements', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('movements', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
    }
};
