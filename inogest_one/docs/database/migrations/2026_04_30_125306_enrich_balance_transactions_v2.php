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
        Schema::table('balance_transactions', function (Blueprint $table) {

            // ── Auditoria e Aprovação ─────────────────────────────────
            $table->string('approval_status', 20)->default('APPROVED')
                  ->after('invoice_id');
            // APPROVED = transação normal confirmada
            // PENDING  = aguarda aprovação de gestor
            // REJECTED = rejeitada

            $table->uuid('approved_by')->nullable()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');

            // ── Imutabilidade (Auditoria Financeira) ──────────────────
            $table->boolean('is_locked')->default(false)->after('approved_at');
            // TRUE = transação fechada, não pode ser editada ou eliminada

            // ── Comprovante ───────────────────────────────────────────
            $table->string('voucher_path', 255)->nullable()->after('is_locked');
            $table->string('voucher_number', 100)->nullable()->after('voucher_path');

            // ── Método de Pagamento ───────────────────────────────────
            $table->string('payment_method', 100)->nullable()->after('voucher_number');
            // Ex: Transferência, TPA, Numerário, Cheque

            // ── Categorização ─────────────────────────────────────────
            $table->string('category', 100)->nullable()->after('payment_method');
            // Ex: DEPOSIT, INVOICE_PAYMENT, CASH_PURCHASE, REFILL, REVERSAL

            // ── Metadata (JSON livre para extensões futuras) ──────────
            $table->json('metadata')->nullable()->after('category');

            // ── Referência Polimórfica Genérica ───────────────────────
            // Permite ligar a qualquer entidade (Invoice, PurchasePlan, etc.)
            $table->string('reference_type', 255)->nullable()->after('metadata');
            $table->uuid('reference_id')->nullable()->after('reference_type');

            // ── Data da Transação (diferente do created_at) ───────────
            $table->date('transaction_date')->nullable()->after('reference_id');
            // Permite registar uma transação com data retroativa

            // ── Chave Estrangeira para approved_by ────────────────────
            $table->foreign('approved_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            // ── Índices para performance ──────────────────────────────
            $table->index(['source_type', 'source_id', 'approval_status']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('transaction_date');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('balance_transactions', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['source_type', 'source_id', 'approval_status']);
            $table->dropIndex(['reference_type', 'reference_id']);
            $table->dropIndex(['transaction_date']);
            $table->dropIndex(['category']);

            $table->dropColumn([
                'approval_status', 'approved_by', 'approved_at',
                'is_locked', 'voucher_path', 'voucher_number',
                'payment_method', 'category', 'metadata',
                'reference_type', 'reference_id', 'transaction_date',
            ]);
        });
    }
};
