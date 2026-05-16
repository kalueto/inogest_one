<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Adicionar company_id a workflow_steps
        if (Schema::hasTable('workflow_steps') && !Schema::hasColumn('workflow_steps', 'company_id')) {
            Schema::table('workflow_steps', function (Blueprint $table) {
                $table->uuid('company_id')->nullable()->after('workflow_run_id');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
                $table->index('company_id');
            });
        }

        // Adicionar company_id a workflow_logs
        if (Schema::hasTable('workflow_logs') && !Schema::hasColumn('workflow_logs', 'company_id')) {
            Schema::table('workflow_logs', function (Blueprint $table) {
                $table->uuid('company_id')->nullable()->after('workflow_run_id');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
                $table->index('company_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('workflow_steps') && Schema::hasColumn('workflow_steps', 'company_id')) {
            Schema::table('workflow_steps', function (Blueprint $table) {
                $table->dropForeign(['company_id']);
                $table->dropIndex(['company_id']);
                $table->dropColumn('company_id');
            });
        }

        if (Schema::hasTable('workflow_logs') && Schema::hasColumn('workflow_logs', 'company_id')) {
            Schema::table('workflow_logs', function (Blueprint $table) {
                $table->dropForeign(['company_id']);
                $table->dropIndex(['company_id']);
                $table->dropColumn('company_id');
            });
        }
    }
};
