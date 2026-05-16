<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_operational_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('operational_profile_id');
            $table->uuid('operational_area_id')->nullable();
            $table->boolean('is_primary')->default(false);   // Perfil principal do utilizador
            $table->boolean('is_active')->default(true);
            $table->json('custom_config')->nullable();       // Overrides por utilizador
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('operational_profile_id')->references('id')->on('operational_profiles');
            $table->foreign('operational_area_id')->references('id')->on('operational_areas');
            $table->index(['user_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_operational_assignments');
    }
};
