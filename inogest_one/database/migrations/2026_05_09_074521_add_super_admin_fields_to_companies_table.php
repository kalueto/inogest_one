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
        Schema::table('companies', function (Blueprint $table) {
            // Adicionar campos para gestão pelo Super Admin
            if (!Schema::hasColumn('companies', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
            if (!Schema::hasColumn('companies', 'plan_name')) {
                $table->string('plan_name')->default('free')->after('plan');
            }
            if (!Schema::hasColumn('companies', 'plan_item_limit')) {
                $table->integer('plan_item_limit')->default(20)->after('plan_name');
            }
            if (!Schema::hasColumn('companies', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'plan_name', 'plan_item_limit', 'address']);
        });
    }
};
