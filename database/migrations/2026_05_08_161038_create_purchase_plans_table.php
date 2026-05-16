<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('manager_id')->constrained('users')->cascadeOnDelete();
            
            $table->enum('status', ['rascunho', 'aprovado', 'em_compras', 'concluido'])->default('rascunho');
            $table->decimal('valor_total_plano', 15, 2)->default(0);
            $table->date('data_prevista')->nullable();
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para performance
            $table->index(['company_id', 'status', 'created_at']);
            $table->index('manager_id');
        });
        
        // Tabela pivot para vincular purchase_plans com purchase_requests
        Schema::create('purchase_plan_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('purchase_plan_id')->constrained('purchase_plans')->cascadeOnDelete();
            $table->foreignUuid('purchase_request_id')->constrained('purchase_requests')->cascadeOnDelete();
            $table->timestamps();
            
            $table->unique(['purchase_plan_id', 'purchase_request_id'], 'plan_request_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_plan_requests');
        Schema::dropIfExists('purchase_plans');
    }
};
