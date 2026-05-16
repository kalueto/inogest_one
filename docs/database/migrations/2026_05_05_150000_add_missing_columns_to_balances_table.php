<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balances', function (Blueprint $table) {
            if (!Schema::hasColumn('balances', 'period')) {
                $table->string('period')->nullable()->after('company_id');
            }
            if (!Schema::hasColumn('balances', 'period_start')) {
                $table->date('period_start')->nullable()->after('period');
            }
            if (!Schema::hasColumn('balances', 'period_end')) {
                $table->date('period_end')->nullable()->after('period_start');
            }
            if (!Schema::hasColumn('balances', 'total_deposits')) {
                $table->decimal('total_deposits', 15, 2)->default(0)->after('period_end');
            }
            if (!Schema::hasColumn('balances', 'total_expenses')) {
                $table->decimal('total_expenses', 15, 2)->default(0)->after('total_deposits');
            }
            if (!Schema::hasColumn('balances', 'current_balance')) {
                $table->decimal('current_balance', 15, 2)->default(0)->after('total_expenses');
            }
            if (!Schema::hasColumn('balances', 'status')) {
                $table->string('status', 20)->default('OPEN')->after('current_balance');
            }
            if (!Schema::hasColumn('balances', 'notes')) {
                $table->string('notes', 500)->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('balances', function (Blueprint $table) {
            if (Schema::hasColumn('balances', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('balances', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('balances', 'current_balance')) {
                $table->dropColumn('current_balance');
            }
            if (Schema::hasColumn('balances', 'total_expenses')) {
                $table->dropColumn('total_expenses');
            }
            if (Schema::hasColumn('balances', 'total_deposits')) {
                $table->dropColumn('total_deposits');
            }
            if (Schema::hasColumn('balances', 'period_end')) {
                $table->dropColumn('period_end');
            }
            if (Schema::hasColumn('balances', 'period_start')) {
                $table->dropColumn('period_start');
            }
            if (Schema::hasColumn('balances', 'period')) {
                $table->dropColumn('period');
            }
        });
    }
};
