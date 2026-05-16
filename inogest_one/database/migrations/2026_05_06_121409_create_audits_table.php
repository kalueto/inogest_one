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
        Schema::create('audits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->nullable()->index();
            $table->string('auditable_type')->index();
            $table->uuid('auditable_id')->index();
            $table->string('action', 50)->index(); // created, updated, deleted, approved, rejected, etc
            $table->uuid('actor_id')->nullable();
            $table->string('actor_role', 50)->nullable();
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->text('audit_note')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('users')->onDelete('set null');
            
            // Índices compostos para queries comuns
            $table->index(['auditable_type', 'auditable_id']);
            $table->index(['company_id', 'action']);
            $table->index(['actor_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
