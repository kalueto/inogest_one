<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internal_request_items', function (Blueprint $table) {
            // Verificar se a coluna já existe antes de adicionar
            if (!Schema::hasColumn('internal_request_items', 'company_id')) {
                // Adicionar company_id para multi-tenancy
                $table->foreignUuid('company_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('companies')
                      ->cascadeOnDelete();
                
                // Índice para performance
                $table->index(['company_id', 'internal_request_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('internal_request_items', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropIndex(['company_id', 'internal_request_id']);
            $table->dropColumn('company_id');
        });
    }
};
