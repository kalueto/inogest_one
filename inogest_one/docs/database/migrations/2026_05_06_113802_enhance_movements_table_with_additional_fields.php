<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enhance movements table with additional fields for better tracking
     * 
     * Adds:
     * - unit_price: Preço unitário no momento do movimento
     * - total: Valor total do movimento (quantity * unit_price)
     * - area: Área/departamento de destino (ex: Cozinha, Bar, Pastelaria)
     * - approved_by: UUID do usuário que aprovou o movimento
     * - notes: Observações adicionais
     */
    public function up(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            // Campos financeiros
            $table->decimal('unit_price', 15, 2)->nullable()->after('quantity');
            $table->decimal('total', 15, 2)->nullable()->after('unit_price');
            
            // Campos de rastreamento
            $table->string('area', 100)->nullable()->after('reference');
            $table->foreignUuid('approved_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable()->after('approved_by');
            
            // Índices para performance
            $table->index(['company_id', 'type', 'created_at']);
            $table->index(['product_id', 'created_at']);
            $table->index('area');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['company_id', 'type', 'created_at']);
            $table->dropIndex(['product_id', 'created_at']);
            $table->dropIndex(['area']);
            
            $table->dropColumn([
                'unit_price',
                'total',
                'area',
                'approved_by',
                'notes',
            ]);
        });
    }
};
