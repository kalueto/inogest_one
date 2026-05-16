<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('balance_transactions', function (Blueprint $table) {
            // Índice composto para queries de relatório por empresa e período
            if (!$this->indexExists('balance_transactions', 'idx_company_date_status')) {
                $table->index(['company_id', 'transaction_date', 'approval_status'], 'idx_company_date_status');
            }
            
            // Índice para queries de transações por usuário
            if (!$this->indexExists('balance_transactions', 'idx_creator_date')) {
                $table->index(['created_by', 'transaction_date'], 'idx_creator_date');
            }
            
            // Índice para queries de transações bloqueadas
            if (!$this->indexExists('balance_transactions', 'idx_locked_company')) {
                $table->index(['is_locked', 'company_id'], 'idx_locked_company');
            }
            
            // Índice para queries de transações por tipo e categoria
            if (!$this->indexExists('balance_transactions', 'idx_type_category_company')) {
                $table->index(['type', 'category', 'company_id'], 'idx_type_category_company');
            }
        });

        // Índices adicionais em Balance
        Schema::table('balances', function (Blueprint $table) {
            if (!$this->indexExists('balances', 'idx_balance_company_active')) {
                $table->index(['company_id', 'is_active'], 'idx_balance_company_active');
            }
        });

        // Índices adicionais em CashBox
        Schema::table('cash_boxes', function (Blueprint $table) {
            if (!$this->indexExists('cash_boxes', 'idx_cashbox_company_active')) {
                $table->index(['company_id', 'is_active'], 'idx_cashbox_company_active');
            }
        });
    }

    /**
     * Verifica se índice existe.
     */
    private function indexExists(string $table, string $index): bool
    {
        if (config('database.default') === 'sqlite') {
            $indexes = DB::select(
                "SELECT name FROM sqlite_master WHERE type = 'index' AND tbl_name = ? AND name = ?",
                [$table, $index]
            );
            return count($indexes) > 0;
        }

        $indexes = DB::select(
            "SELECT indexname FROM pg_indexes WHERE tablename = ? AND indexname = ?",
            [$table, $index]
        );
        return count($indexes) > 0;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('balance_transactions', function (Blueprint $table) {
            if ($this->indexExists('balance_transactions', 'idx_company_date_status')) {
                $table->dropIndex('idx_company_date_status');
            }
            if ($this->indexExists('balance_transactions', 'idx_creator_date')) {
                $table->dropIndex('idx_creator_date');
            }
            if ($this->indexExists('balance_transactions', 'idx_locked_company')) {
                $table->dropIndex('idx_locked_company');
            }
            if ($this->indexExists('balance_transactions', 'idx_type_category_company')) {
                $table->dropIndex('idx_type_category_company');
            }
        });

        Schema::table('balances', function (Blueprint $table) {
            if ($this->indexExists('balances', 'idx_balance_company_active')) {
                $table->dropIndex('idx_balance_company_active');
            }
        });

        Schema::table('cash_boxes', function (Blueprint $table) {
            if ($this->indexExists('cash_boxes', 'idx_cashbox_company_active')) {
                $table->dropIndex('idx_cashbox_company_active');
            }
        });
    }
};
