<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabela product_yields_base (Valores Padrão do Sistema)
        Schema::create('product_yields_base', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('product_name');              // "Alcatra com osso"
            $table->string('product_name_dosed');        // "Bife de Alcatra"
            $table->string('category');                  // bovino, suino, ave, peixe, legume
            $table->string('family')->nullable();        // carnes, aves, frutos_mar, hortalicas
            $table->decimal('default_yield', 5, 2);      // 65.00 (%)
            $table->decimal('default_portion_grams', 8, 0); // 250 (gramas)
            $table->decimal('default_waste_percentage', 5, 2)->default(0);
            $table->string('unit')->default('kg');       // kg, un, l
            $table->string('suggested_cut')->nullable(); // corte recomendado
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['category', 'family']);
            $table->index('product_name');
        });

        // 2. Tabela product_yields (Valores Personalizados por Restaurante)
        Schema::create('product_yields', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('base_id')->nullable();         // referência ao valor base
            $table->string('product_name');              // pode ser alterado pelo gestor
            $table->string('product_name_dosed');        // pode ser alterado
            $table->string('category');
            $table->string('family')->nullable();
            $table->decimal('yield_percentage', 5, 2);
            $table->decimal('portion_grams', 8, 0);
            $table->decimal('waste_percentage', 5, 2)->default(0);
            $table->string('unit')->default('kg');
            $table->boolean('is_custom')->default(false); // true se alterou o padrão
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('base_id')->references('id')->on('product_yields_base')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users');
            $table->unique(['company_id', 'product_name']);
            $table->index(['company_id', 'category']);
            $table->index(['company_id', 'is_active']);
        });

        // 3. Tabela dosing_batches (Central de Dosagem)
        Schema::create('dosing_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('product_yield_id');
            $table->uuid('source_stock_id')->nullable();
            $table->string('batch_number');              // DOS-20260515-001
            $table->decimal('raw_quantity_kg', 12, 3);
            $table->decimal('dosed_quantity_units', 12, 0);
            $table->decimal('dosed_quantity_kg', 12, 3);
            $table->decimal('waste_kg', 12, 3);
            $table->decimal('actual_yield', 5, 2);
            $table->decimal('cost_per_unit', 15, 2);
            $table->decimal('total_cost', 15, 2);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->uuid('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_yield_id')->references('id')->on('product_yields');
            $table->foreign('processed_by')->references('id')->on('users');
            $table->index(['company_id', 'batch_number']);
            $table->index(['company_id', 'status']);
        });

        // 4. Tabela dosed_stock (Estoque de Doses Prontas)
        Schema::create('dosed_stock', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('product_yield_id');
            $table->uuid('dosing_batch_id');
            $table->uuid('operational_area_id')->nullable();
            $table->decimal('quantity_units', 12, 0);
            $table->decimal('quantity_kg', 12, 3);
            $table->decimal('cost_per_unit', 15, 2);
            $table->decimal('total_value', 15, 2);
            $table->date('expiry_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_yield_id')->references('id')->on('product_yields');
            $table->foreign('dosing_batch_id')->references('id')->on('dosing_batches');
            $table->foreign('operational_area_id')->references('id')->on('operational_areas');
            $table->index(['company_id', 'product_yield_id', 'is_active'], 'dosed_stock_active_idx');
            $table->index(['company_id', 'operational_area_id']);
        });

        // 5. Tabela production_maps (Mapa de Produção Diário)
        Schema::create('production_maps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->date('production_date');
            $table->enum('shift', ['morning', 'afternoon', 'night'])->default('morning');
            $table->uuid('product_yield_id');
            
            // Planeamento
            $table->integer('planned_units')->default(0);
            $table->integer('stock_available_units')->default(0);
            $table->integer('units_to_dose')->default(0);      // calculado: planned - stock
            $table->decimal('raw_kg_to_request', 12, 3)->default(0); // kg a requisitar
            
            // Execução (preenchido após o turno)
            $table->integer('actual_units')->nullable();
            $table->integer('waste_units')->default(0);
            $table->decimal('waste_kg', 12, 3)->default(0);
            $table->text('waste_reason')->nullable();
            $table->text('observations')->nullable();
            
            // Status
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled'])->default('planned');
            
            // Responsáveis
            $table->uuid('planned_by')->nullable();
            $table->uuid('executed_by')->nullable();
            
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_yield_id')->references('id')->on('product_yields');
            $table->foreign('planned_by')->references('id')->on('users');
            $table->foreign('executed_by')->references('id')->on('users');
            $table->index(['company_id', 'production_date', 'shift']);
            $table->unique(['company_id', 'production_date', 'shift', 'product_yield_id'], 'prod_map_unique');
        });

        // 6. Tabela production_costs (Apuração de Custos)
        Schema::create('production_costs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->date('production_date');
            $table->uuid('product_yield_id');
            $table->integer('units_produced');
            $table->integer('units_sold')->nullable();
            $table->integer('units_wasted');
            $table->decimal('cost_per_unit', 15, 2);
            $table->decimal('total_cost', 15, 2);
            $table->decimal('total_waste_cost', 15, 2);
            $table->decimal('suggested_price', 15, 2)->nullable();
            $table->decimal('actual_margin', 5, 2)->nullable();
            $table->timestamps();
            
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_yield_id')->references('id')->on('product_yields');
            $table->index(['company_id', 'production_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_costs');
        Schema::dropIfExists('production_maps');
        Schema::dropIfExists('dosed_stock');
        Schema::dropIfExists('dosing_batches');
        Schema::dropIfExists('product_yields');
        Schema::dropIfExists('product_yields_base');
    }
};
