<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->string('slug');                     // cozinha_principal, bar_vip, economato
            $table->string('name');                     // Cozinha Principal
            $table->string('type');                     // kitchen, bar, admin, finance, sales
            $table->json('metadata')->nullable();       // Configurações específicas da área
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies');
            $table->unique(['company_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_areas');
    }
};
