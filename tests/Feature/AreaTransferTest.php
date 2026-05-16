<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Area;
use App\Models\Product;
use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\AreaInventory;
use App\Models\Movement;
use App\Services\AreaTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreaTransferTest extends TestCase
{
    use RefreshDatabase;

    protected AreaTransferService $service;
    protected Company $company;
    protected User $user;
    protected Area $area;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->company = Company::factory()->create(['plan' => 'ouro']);
        $this->user = User::factory()->create(['company_id' => $this->company->id]);
        $this->area = Area::factory()->create(['company_id' => $this->company->id, 'name' => 'Cozinha']);
        $this->product = Product::factory()->create([
            'company_id' => $this->company->id,
            'stock' => 100,
            'unit_price' => 5.00,
        ]);
        
        $this->service = app(AreaTransferService::class);
    }

    /** @test */
    public function it_transfers_from_economato_to_area()
    {
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'destination_area_id' => $this->area->id,
            'status' => 'aprovado',
        ]);
        
        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_requested' => 10,
            'quantity_approved' => 10,
        ]);
        
        $this->service->transferFromEconomato($request);
        
        // Verifica estoque central diminuiu
        $this->product->refresh();
        $this->assertEquals(90, $this->product->stock);
        
        // Verifica área recebeu
        $this->assertDatabaseHas('area_inventories', [
            'area_id' => $this->area->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
        
        // Verifica movimento registrado
        $this->assertDatabaseHas('movements', [
            'type' => 'transfer_to_area',
            'area_id' => $this->area->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
        
        // Verifica status atualizado
        $request->refresh();
        $this->assertEquals('entregue', $request->status);
    }

    /** @test */
    public function it_calculates_weighted_average_cost()
    {
        $areaInventory = AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
            'average_cost' => 5.00,
        ]);
        
        // Adiciona mais estoque com custo diferente
        $areaInventory->addStock(20, 6.00);
        
        // Custo médio = (10*5 + 20*6) / 30 = 170/30 = 5.67
        $this->assertEquals(5.67, round($areaInventory->average_cost, 2));
        $this->assertEquals(30, $areaInventory->quantity);
    }

    /** @test */
    public function it_prevents_transfer_with_insufficient_stock()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Estoque insuficiente');
        
        $areaInventory = AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $this->product->id,
            'quantity' => 5,
        ]);
        
        $areaInventory->removeStock(10);
    }

    /** @test */
    public function it_transfers_between_areas()
    {
        $areaFrom = Area::factory()->create(['company_id' => $this->company->id, 'name' => 'Cozinha']);
        $areaTo = Area::factory()->create(['company_id' => $this->company->id, 'name' => 'Pastelaria']);
        
        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $areaFrom->id,
            'product_id' => $this->product->id,
            'quantity' => 50,
            'average_cost' => 5.00,
        ]);
        
        $this->service->transferBetweenAreas(
            $this->company->id,
            $areaFrom->id,
            $areaTo->id,
            $this->product->id,
            20,
            'Transferência teste'
        );
        
        // Verifica origem diminuiu
        $this->assertDatabaseHas('area_inventories', [
            'area_id' => $areaFrom->id,
            'product_id' => $this->product->id,
            'quantity' => 30,
        ]);
        
        // Verifica destino recebeu
        $this->assertDatabaseHas('area_inventories', [
            'area_id' => $areaTo->id,
            'product_id' => $this->product->id,
            'quantity' => 20,
        ]);
        
        // Verifica 2 movimentos criados
        $this->assertEquals(2, Movement::where('type', 'transfer_between_areas')->count());
    }

    /** @test */
    public function it_returns_area_stock_summary()
    {
        AreaInventory::factory()->count(3)->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'quantity' => 50,
            'average_cost' => 10,
        ]);
        
        AreaInventory::factory()->lowStock()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
        ]);
        
        $summary = $this->service->getAreaStockSummary($this->area->id);
        
        $this->assertEquals(4, $summary['total_items']);
        $this->assertEquals(1, $summary['low_stock_items']);
        $this->assertGreaterThan(0, $summary['total_value']);
    }

    /** @test */
    public function it_prevents_transfer_of_non_approved_request()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Apenas requisições aprovadas');
        
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'pendente',
        ]);
        
        $this->service->transferFromEconomato($request);
    }

    /** @test */
    public function it_creates_area_inventory_if_not_exists()
    {
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'destination_area_id' => $this->area->id,
            'status' => 'aprovado',
        ]);
        
        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_approved' => 15,
        ]);
        
        $this->assertEquals(0, AreaInventory::count());
        
        $this->service->transferFromEconomato($request);
        
        $this->assertEquals(1, AreaInventory::count());
        
        $inventory = AreaInventory::first();
        $this->assertEquals(15, $inventory->quantity);
        $this->assertEquals($this->product->unit, $inventory->unit);
    }
}
