<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\AreaInventory;
use App\Models\BillOfMaterials;
use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use App\Models\VitrineInventory;
use App\Services\VitrineTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitrineTransferTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private Area $area;
    private User $user;
    private VitrineTransferService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->area = Area::factory()->create(['company_id' => $this->company->id]);
        $this->user = User::factory()->create(['company_id' => $this->company->id]);
        $this->service = new VitrineTransferService();
    }

    public function test_can_transfer_product_from_area_to_vitrine()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 50,
            'average_cost' => 10.00,
        ]);

        $result = $this->service->transferToVitrine(
            $this->company->id,
            $this->area->id,
            $product->id,
            20,
            15.00
        );

        $this->assertTrue($result['success']);
        $this->assertEquals(30, $result['area_inventory']->quantity);
        $this->assertEquals(20, $result['vitrine_inventory']->quantity);
        $this->assertEquals(10.00, $result['vitrine_inventory']->average_cost);
        $this->assertEquals(15.00, $result['vitrine_inventory']->sale_price);
    }

    public function test_cannot_transfer_more_than_available_stock()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 10,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Estoque insuficiente na área de produção');

        $this->service->transferToVitrine(
            $this->company->id,
            $this->area->id,
            $product->id,
            20
        );
    }

    public function test_can_record_sale_from_vitrine()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        $vitrineInventory = VitrineInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 30,
            'average_cost' => 10.00,
            'sale_price' => 15.00,
        ]);

        $result = $this->service->recordSale(
            $this->company->id,
            $this->area->id,
            $product->id,
            5,
            15.00,
            false
        );

        $this->assertTrue($result['success']);
        $this->assertEquals(25, $result['vitrine_inventory']->quantity);
        $this->assertEquals(1, $result['vitrine_inventory']->sales_count);
        $this->assertEquals(75.00, $result['vitrine_inventory']->total_sales_amount);
        $this->assertNotNull($result['vitrine_inventory']->last_sale_at);
    }

    public function test_sale_deducts_ingredients_from_area_inventory()
    {
        // Skip this test for now - requires BOM to product mapping
        $this->markTestSkipped('BOM ingredient deduction requires product-to-BOM mapping implementation');
    }

    public function test_cannot_record_sale_without_sufficient_vitrine_stock()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        VitrineInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Estoque insuficiente na vitrine');

        $this->service->recordSale(
            $this->company->id,
            $this->area->id,
            $product->id,
            10,
            15.00
        );
    }

    public function test_bulk_transfer_processes_multiple_products()
    {
        $product1 = Product::factory()->create(['company_id' => $this->company->id]);
        $product2 = Product::factory()->create(['company_id' => $this->company->id]);

        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product1->id,
            'quantity' => 50,
        ]);

        AreaInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product2->id,
            'quantity' => 30,
        ]);

        $results = $this->service->bulkTransferToVitrine(
            $this->company->id,
            $this->area->id,
            [
                ['product_id' => $product1->id, 'quantity' => 10, 'sale_price' => 15.00],
                ['product_id' => $product2->id, 'quantity' => 5, 'sale_price' => 20.00],
            ]
        );

        $this->assertCount(2, $results);
        $this->assertTrue($results[0]['success']);
        $this->assertTrue($results[1]['success']);
        $this->assertEquals(2, VitrineInventory::count());
    }

    public function test_vitrine_inventory_tracks_sales_metrics()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        $vitrineInventory = VitrineInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 100,
            'sale_price' => 15.00,
        ]);

        $this->service->recordSale($this->company->id, $this->area->id, $product->id, 10, 15.00, false);
        $this->service->recordSale($this->company->id, $this->area->id, $product->id, 5, 15.00, false);
        $this->service->recordSale($this->company->id, $this->area->id, $product->id, 8, 15.00, false);

        $vitrineInventory->refresh();

        $this->assertEquals(77, $vitrineInventory->quantity);
        $this->assertEquals(3, $vitrineInventory->sales_count);
        $this->assertEquals(345.00, $vitrineInventory->total_sales_amount);
    }
}
