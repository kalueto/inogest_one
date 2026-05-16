<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();

            $table->string('name')->index();
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            $table->foreignUuid('responsible_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('period')->index();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            $table->decimal('max_limit', 15, 2)->nullable();
            $table->decimal('min_limit', 15, 2)->default(0);
            $table->decimal('initial_balance', 15, 2)->default(0);
            $table->decimal('total_refills', 15, 2)->default(0);
            $table->decimal('total_expenses', 15, 2)->default(0);
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->decimal('physical_count', 15, 2)->nullable();
            $table->decimal('difference', 15, 2)->default(0);
            $table->timestamp('last_count_at')->nullable();

            $table->text('notes')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->boolean('is_active')->default(true)->index();
            $table->enum('status', ['OPEN', 'RECONCILING', 'CLOSED'])->default('OPEN')->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'period', 'code']);
            $table->index(['company_id', 'is_active']);
            $table->index(['company_id', 'responsible_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_boxes');
    }
};
