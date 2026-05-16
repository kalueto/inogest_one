<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_experiences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('operational_profile_id');
            $table->string('type');                      // dashboard, menu, widget, kpi, shortcut
            $table->string('key');                       // stock_critical, pending_approvals
            $table->string('label');                     // Stock Crítico
            $table->string('icon')->nullable();          // fas fa-box
            $table->string('route')->nullable();         // /inventory/critical
            $table->string('component')->nullable();     // livewire.component.name
            $table->json('config')->nullable();          // Configurações do widget
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            
            $table->foreign('operational_profile_id')->references('id')->on('operational_profiles')->onDelete('cascade');
            $table->index(['operational_profile_id', 'type', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_experiences');
    }
};
