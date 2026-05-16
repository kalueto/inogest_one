<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\AreaInventory;
use App\Models\BillOfMaterials;
use App\Models\BomItem;
use App\Models\Company;
use App\Models\Product;
use App\Models\SalesMirror;
use App\Models\ShiftInventory;
use App\Models\User;
use App\Services\ShiftClosingService;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftClosingTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private Area $area;
    private User $user;
    private ShiftClosingService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->area = Area::factory()->create(['company_id' => $this->company->id]);
        $this->user = User::factory()->create(['company_id' => $this->company->id]);
        
        // Definir contexto da empresa para os Traits BelongsToCompany funcionarem
        app()->instance('current_company_id', $this->company->id);

        $this->service = new ShiftClosingService();
    }

    public function test_closing_shift_deducts_ingredients_from_area_inventory()
    {
        // 1. Criar Ingredientes (Produtos Raw)
        $meat = Product::factory()->create(['company_id' => $this->company->id, 'name' => 'Carne']);
        $bread = Product::factory()->create(['company_id' => $this->company->id, 'name' => 'Pão']);

        // 2. Criar Prato (Produto Transformed)
        $burger = Product::factory()->create(['company_id' => $this->company->id, 'name' => 'Hambúrguer']);

        // 3. Adicionar Stock Inicial na Área
        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $meat->id,
            'quantity' => 10, // 10kg
            'average_cost' => 500,
        ]);
        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $bread->id,
            'quantity' => 20, // 20 un
            'average_cost' => 20,
        ]);

        // 4. Criar Ficha Técnica (BOM)
        $bom = BillOfMaterials::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'area_id' => $this->area->id,
            'product_id' => $burger->id,
            'name' => 'Burger Recipe',
            'portion_quantity' => 1,
        ]);

        BomItem::create([
            'company_id' => $this->company->id,
            'bom_id' => $bom->id,
            'product_id' => $meat->id,
            'product_name' => 'Carne',
            'quantity_used' => 0.2, // 200g por burger
            'unit' => 'kg',
        ]);
        BomItem::create([
            'company_id' => $this->company->id,
            'bom_id' => $bom->id,
            'product_id' => $bread->id,
            'product_name' => 'Pão',
            'quantity_used' => 1, // 1 un por burger
            'unit' => 'un',
        ]);

        // 5. Simular Vendas (Sales Mirror)
        SalesMirror::create([
            'company_id' => $this->company->id,
            'user_id' => $this->user->id,
            'sale_date' => now(),
            'product_id' => $burger->id,
            'quantity_sold' => 10,
            'amount' => 5000,
        ]);

        // 6. Criar e Fechar Turno
        $shift = ShiftInventory::create([
            'company_id' => $this->company->id,
            'user_id' => $this->user->id,
            'area_id' => $this->area->id,
            'shift_name' => 'Manhã',
            'shift_date' => now(),
            'responsible' => 'Test User',
            'status' => 'aberto',
        ]);

        $this->service->closeShift($shift);

        // 7. Verificar se o stock foi abatido corretamente
        // Carne: 10 - (10 * 0.2) = 10 - 2 = 8
        // Pão: 20 - (10 * 1) = 20 - 10 = 10
        
        $meatInv = AreaInventory::where('area_id', $this->area->id)->where('product_id', $meat->id)->first();
        $breadInv = AreaInventory::where('area_id', $this->area->id)->where('product_id', $bread->id)->first();

        $this->assertEquals(8, $meatInv->quantity);
        $this->assertEquals(10, $breadInv->quantity);
        $this->assertEquals('fechado', $shift->fresh()->status);
        $this->assertEquals(5000, $shift->fresh()->total_sales_amount);
    }
}
