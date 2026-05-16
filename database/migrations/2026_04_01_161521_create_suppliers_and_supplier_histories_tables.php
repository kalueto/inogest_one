<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela de Fornecedores
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('company_name');
            $table->string('nif')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            // Dados Bancários
            $table->string('bank_name')->nullable();
            $table->string('agency')->nullable();
            $table->string('account')->nullable();
            $table->string('account_digit')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'is_active']);
            $table->index('company_name');
        });

        // Tabela de Histórico de Fornecedores
        Schema::create('supplier_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('action');
            $table->timestamp('date')->useCurrent();
            $table->string('user_name')->nullable();
            $table->json('changes')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'supplier_id']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_histories');
        Schema::dropIfExists('suppliers');
    }
};
