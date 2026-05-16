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
        Schema::create('company_subscriptions', function (Blueprint $row) {
            $row->uuid('id')->primary();
            $row->foreignUuid('company_id')->constrained()->onDelete('cascade');
            $row->string('plan_name');
            $row->decimal('amount', 15, 2);
            $row->string('currency')->default('AOA');
            $row->string('status')->default('active'); // active, expired, pending
            $row->timestamp('starts_at');
            $row->timestamp('ends_at')->nullable();
            $row->string('payment_method')->nullable();
            $row->string('invoice_number')->nullable();
            $row->text('notes')->nullable();
            $row->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_subscriptions');
    }
};
