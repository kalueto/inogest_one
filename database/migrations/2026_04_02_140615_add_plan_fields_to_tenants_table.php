<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Esta migração foi absorvida pela nova tabela 'companies'.
 * Os campos plan_name e plan_item_limit foram integrados
 * diretamente na migração create_companies_table (via coluna 'plan').
 * Mantida como no-op para preservar o histórico de migrações.
 */
return new class extends Migration
{
    public function up(): void
    {
        // No-op: campos de plano já existem na tabela 'companies'
    }

    public function down(): void
    {
        // No-op
    }
};
