<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Limpeza de tabelas antigas para evitar conflitos de UUID
        Schema::dropIfExists('balance_transactions');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('cash_boxes');
        Schema::dropIfExists('balances');

        // ─── BALANCES (Contas Bancárias / Cartões de Compra) ───────────────────
        Schema::create('balances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');

            $table->string('name');                          // Ex: "Cartão BFA Compras"
            $table->string('type')->default('bank_card');    // bank_account | bank_card | digital_wallet
            $table->string('bank_name')->nullable();         // Ex: "BFA", "BIC"
            $table->string('account_number')->nullable();    // Últimos 4 dígitos
            $table->decimal('current_balance', 18, 2)->default(0);
            $table->string('currency', 3)->default('AOA');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');

            $table->index(['company_id', 'is_active']);
        });

        // ─── CASH BOXES (Caixas Físicas) ──────────────────────────────────────
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');

            $table->string('name');                          // Ex: "Caixa Principal"
            $table->decimal('current_balance', 18, 2)->default(0);
            $table->decimal('opening_balance', 18, 2)->default(0);
            $table->string('currency', 3)->default('AOA');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');

            $table->index(['company_id', 'is_active']);
        });

        // ─── BALANCE TRANSACTIONS (Histórico Polimórfico) ──────────
        Schema::create('balance_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');

            // Polimorfismo: source_type (App\Models\Balance ou App\Models\CashBox)
            $table->string('source_type');                   
            $table->uuid('source_id');                       

            $table->string('type');                          // 'credit' | 'debit' | 'transfer'
            $table->decimal('amount', 18, 2);
            $table->decimal('balance_before', 18, 2);
            $table->decimal('balance_after', 18, 2);

            $table->string('description');
            $table->string('reference')->nullable();         // Nº de fatura, etc.
            $table->uuid('invoice_id')->nullable();          

            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->index(['company_id', 'source_type', 'source_id']);
            $table->index(['company_id', 'invoice_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balance_transactions');
        Schema::dropIfExists('cash_boxes');
        Schema::dropIfExists('balances');
    }
};
