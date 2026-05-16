<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('balances');
        Schema::create('balances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('created_by');

            $table->date('date');
            // Saldo vindo do registo anterior (ou introduzido manualmente)
            $table->decimal('initial_balance', 15, 2)->default(0);
            // Valor transferido do banco para o cartão de compras
            $table->decimal('transferred_amount', 15, 2)->default(0);
            // Auto-calculado: soma das entradas (invoices) do dia
            $table->decimal('total_purchases', 15, 2)->default(0);
            // Auto-calculado: initial + transferred - purchases
            $table->decimal('final_balance', 15, 2)->default(0);

            $table->string('voucher_number')->nullable(); // Nº do comprovativo
            $table->string('approved_by')->nullable();   // Nome livre (não FK)
            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')
                  ->references('id')->on('companies')
                  ->onDelete('cascade');
            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->onDelete('restrict');

            // Índices
            $table->index(['company_id', 'date']);
            $table->index(['company_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balances');
    }
};
