<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * OPERATIONAL PROFILES TABLE — Inogest-One
 *
 * Entidade de plataforma (NÃO pertence a um tenant).
 * Define perfis operacionais que controlam a EXPERIÊNCIA do utilizador
 * (dashboard, sidebar, widgets, KPIs) sem interferir no RBAC.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 80)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('icon', 50)->nullable();          // Lucide icon name
            $table->string('color', 20)->nullable();          // Hex color
            $table->string('dashboard_type', 50)->default('default'); // Which dashboard layout to render
            $table->boolean('is_system')->default(false);     // System profiles can't be deleted
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('is_system');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_profiles');
    }
};
