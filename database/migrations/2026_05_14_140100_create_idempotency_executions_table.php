<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idempotency_executions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('shift_inventory_id')->nullable()->index();
            $table->string('operation'); // e.g., shift_close
            $table->string('execution_uuid')->unique();
            $table->string('processed_hash')->nullable();
            $table->string('execution_signature')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['company_id','operation','shift_inventory_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idempotency_executions');
    }
};
