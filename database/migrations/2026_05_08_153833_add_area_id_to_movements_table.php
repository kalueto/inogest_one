<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            // Adicionar area_id como FK para areas
            $table->foreignUuid('area_id')
                  ->nullable()
                  ->after('balance_after')
                  ->constrained('areas')
                  ->nullOnDelete();
            
            // Índice para performance em queries por área
            $table->index(['company_id', 'area_id', 'created_at']);
            
            // Manter campo area (string) como deprecated - será removido futuramente
            // Não fazemos nada com ele agora para manter compatibilidade
        });
    }

    public function down(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropIndex(['company_id', 'area_id', 'created_at']);
            $table->dropColumn('area_id');
        });
    }
};
