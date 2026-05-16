<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operational_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('operational_profiles', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_system');
            }
            if (!Schema::hasColumn('operational_profiles', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_system');
            }
            if (!Schema::hasColumn('operational_profiles', 'config')) {
                $table->json('config')->nullable()->after('color');
            }
            
            // Alterar defaults se necessário
            $table->string('icon', 50)->default('fas fa-utensils')->change();
            $table->string('color', 20)->default('#F97316')->change();
        });
    }

    public function down(): void
    {
        Schema::table('operational_profiles', function (Blueprint $table) {
            $table->dropColumn(['sort_order', 'is_active', 'config']);
        });
    }
};
