<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internal_requests', function (Blueprint $table) {
            // Adicionar area_id como FK para areas
            $table->foreignUuid('area_id')
                  ->nullable()
                  ->after('approved_by')
                  ->constrained('areas')
                  ->nullOnDelete();
            
            // Índice para performance
            $table->index(['company_id', 'area_id', 'status']);
            
            // Manter campo department (string) como deprecated
            // Será removido futuramente após validação completa
        });
    }

    public function down(): void
    {
        Schema::table('internal_requests', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropIndex(['company_id', 'area_id', 'status']);
            $table->dropColumn('area_id');
        });
    }
};
