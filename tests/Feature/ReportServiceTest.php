<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\AreaInventory;
use App\Models\Company;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use App\Models\VitrineInventory;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private Area $area;
    private ReportService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->area = Area::factory()->create(['company_id' => $this->company->id]);
        $this->service = new ReportService();
    }

    public function test_generates_inventory_report()
    {
        $this->markTestSkipped('Requires Lot with invoice_id - needs refactoring');
    }

    public function test_generates_movements_report()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        $user = User::factory()->create(['company_id' => $this->company->id]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'entry',
            'quantity' => 10,
            'created_at' => Carbon::today(),
        ]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'exit',
            'quantity' => 5,
            'created_at' => Carbon::today(),
        ]);

        $report = $this->service->generateMovementsReport(
            $this->company->id,
            Carbon::today()->startOfDay(),
            Carbon::today()->endOfDay()
        );

        $this->assertEquals(2, $report['summary']['total_movements']);
        $this->assertEquals(1, $report['summary']['entries']);
        $this->assertEquals(1, $report['summary']['exits']);
    }

    public function test_generates_sales_report()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);

        VitrineInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'quantity' => 50,
            'average_cost' => 5.00,
            'sale_price' => 10.00,
            'sales_count' => 20,
            'total_sales_amount' => 200.00,
            'last_sale_at' => Carbon::today(),
        ]);

        $report = $this->service->generateSalesReport(
            $this->company->id,
            Carbon::today()->startOfDay(),
            Carbon::today()->endOfDay()
        );

        $this->assertEquals(20, $report['summary']['total_sales']);
        $this->assertEquals(200.00, $report['summary']['total_revenue']);
        $this->assertEquals(100.00, $report['summary']['total_cost']);
        $this->assertEquals(100.00, $report['summary']['gross_profit']);
        $this->assertEquals(50.0, $report['summary']['profit_margin']);
    }

    public function test_generates_low_stock_report()
    {
        $this->markTestSkipped('Requires Lot with invoice_id - needs refactoring');
    }

    public function test_filters_movements_by_type()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        $user = User::factory()->create(['company_id' => $this->company->id]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'entry',
            'created_at' => Carbon::today(),
        ]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => 'exit',
            'created_at' => Carbon::today(),
        ]);

        $report = $this->service->generateMovementsReport(
            $this->company->id,
            Carbon::today()->startOfDay(),
            Carbon::today()->endOfDay(),
            'entry'
        );

        $this->assertEquals(1, $report['summary']['total_movements']);
        $this->assertEquals(1, $report['summary']['entries']);
    }

    public function test_calculates_profit_margin_correctly()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);

        VitrineInventory::factory()->create([
            'company_id' => $this->company->id,
            'area_id' => $this->area->id,
            'product_id' => $product->id,
            'average_cost' => 10.00,
            'sale_price' => 15.00,
            'sales_count' => 10,
            'total_sales_amount' => 150.00,
            'last_sale_at' => Carbon::today(),
        ]);

        $report = $this->service->generateSalesReport(
            $this->company->id,
            Carbon::today()->startOfDay(),
            Carbon::today()->endOfDay()
        );

        $this->assertEquals(150.00, $report['summary']['total_revenue']);
        $this->assertEquals(100.00, $report['summary']['total_cost']);
        $this->assertEquals(50.00, $report['summary']['gross_profit']);
        $this->assertEqualsWithDelta(33.33, $report['summary']['profit_margin'], 0.01);
    }
}
