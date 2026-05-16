<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Atualiza a tabela invoices para o esquema completo multi-tenant.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // FK para empresa (UUID) — isolamento multi-tenant
            if (!Schema::hasColumn('invoices', 'company_id')) {
                $table->foreignUuid('company_id')->after('id')->nullable()->constrained('companies')->cascadeOnDelete();
            }

            // FK para fornecedor
            if (!Schema::hasColumn('invoices', 'supplier_id')) {
                $table->foreignId('supplier_id')->after('company_id')->nullable()->constrained()->nullOnDelete();
            }

            // Número da fatura (único por empresa)
            if (!Schema::hasColumn('invoices', 'invoice_number')) {
                $table->string('invoice_number')->after('supplier_id')->index();
            }

            // Data de compra
            if (!Schema::hasColumn('invoices', 'purchase_date')) {
                $table->date('purchase_date')->after('issue_date')->nullable();
            }

            // Status da fatura
            if (!Schema::hasColumn('invoices', 'status')) {
                $table->enum('status', ['DRAFT', 'FINALIZED', 'CANCELLED'])->after('total_amount')->default('DRAFT');
            }

            // Notas
            if (!Schema::hasColumn('invoices', 'notes')) {
                $table->text('notes')->after('status')->nullable();
            }

            // Criado por (UUID — referencia users.id)
            if (!Schema::hasColumn('invoices', 'created_by')) {
                $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            }

            // Remover colunas antigas da migração original
            if (Schema::hasColumn('invoices', 'supplier_name')) {
                // Drop index first to avoid SQLite issues
                $table->dropIndex(['supplier_name']);
                $table->dropColumn('supplier_name');
            }
            if (Schema::hasColumn('invoices', 'document_number')) {
                $table->dropColumn('document_number');
            }

            // Índices compostos
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'invoice_number']);
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'invoice_number']);

            foreach (['company_id', 'supplier_id', 'created_by'] as $col) {
                if (Schema::hasColumn('invoices', $col)) {
                    $table->dropForeign([$col]);
                    $table->dropColumn($col);
                }
            }

            foreach (['invoice_number', 'purchase_date', 'status', 'notes'] as $col) {
                if (Schema::hasColumn('invoices', $col)) {
                    $table->dropColumn($col);
                }
            }

            if (!Schema::hasColumn('invoices', 'supplier_name')) {
                $table->string('supplier_name')->index();
            }
            if (!Schema::hasColumn('invoices', 'document_number')) {
                $table->string('document_number');
            }
        });
    }
};
