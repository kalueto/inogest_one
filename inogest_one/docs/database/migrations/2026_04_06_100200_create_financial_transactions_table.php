<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();

            $table->enum('type', [
                'DEPOSIT',
                'REFILL',
                'INVOICE_PAYMENT',
                'CASH_PURCHASE',
                'TRANSFER_OUT',
                'TRANSFER_IN',
                'ADJUSTMENT',
                'REVERSAL',
            ])->index();

            $table->enum('source', ['BALANCE', 'CASH_BOX'])->index();
            $table->uuid('balance_id')->nullable();
            $table->uuid('cash_box_id')->nullable();
            // FK adicionadas pela migration de consolidação (2026_04_29_080936)
            // pois os tipos das PKs mudam de bigint para uuid nessa migration

            // Polimórfico — mantém string + integer por flexibilidade
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->index(['reference_type', 'reference_id']);

            $table->decimal('amount', 15, 2);
            $table->enum('direction', ['IN', 'OUT'])->index();
            $table->decimal('running_balance', 15, 2);

            $table->string('description')->nullable();
            $table->string('voucher_path')->nullable();
            $table->string('voucher_number')->nullable();

            $table->string('payment_method')->nullable();
            $table->string('category')->nullable();
            $table->json('metadata')->nullable();

            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->enum('approval_status', ['PENDING', 'APPROVED', 'REJECTED'])->default('APPROVED')->index();

            $table->boolean('is_locked')->default(false);
            $table->timestamp('transaction_date');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'source', 'transaction_date']);
            $table->index(['company_id', 'type', 'transaction_date']);
            $table->index(['company_id', 'direction']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
