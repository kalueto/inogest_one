<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the operational_profile_id FK to users table.
 * ON DELETE SET NULL — removing a profile never breaks users.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('operational_profile_id')->nullable()->after('profile_id');

            $table->foreign('operational_profile_id')
                  ->references('id')
                  ->on('operational_profiles')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['operational_profile_id']);
            $table->dropColumn('operational_profile_id');
        });
    }
};
