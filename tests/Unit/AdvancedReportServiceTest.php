<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\CashBox;
use App\Services\AdvancedReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdvancedReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private AdvancedReportService $service;
    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AdvancedReportService();
        $this->company = Company::factory()->create();
    }

    /** @test */
    public function it_calculates_formal_purchase_report_correctly()
    {
        $invoice = Invoice::factory()->create([
            'company_id' => $this->company->id,
            'purchase_date' => now()->toDateString(),
        ]);

        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'company_id' => $this->company->id,
            'product_name' => 'Test Product',
            'category' => 'BAR',
            'quantity' => 10,
            'unit' => 'UN',
            'unit_price' => 100,
            'total_price' => 1000,
        ]);

        $report = $this->service->getFormalPurchaseReport(
            $this->company->id,
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString()
        );

        $this->assertEquals(1000, $report['total_value']);
        $this->assertArrayHasKey('BAR', $report['categories']);
        $this->assertEquals(1000, $report['categories']['BAR']['subtotal']);
    }

    /** @test */
    public function it_calculates_informal_purchase_report_correctly()
    {
        CashBox::factory()->create([
            'company_id' => $this->company->id,
            'amount' => 500,
            'transaction_type' => 'entrada',
            'description' => 'Initial Fund',
            'date' => now(),
        ]);

        CashBox::factory()->create([
            'company_id' => $this->company->id,
            'amount' => 200,
            'transaction_type' => 'saida',
            'description' => '📥 COMPRA: Batata @ Mercado X',
            'date' => now(),
        ]);

        $report = $this->service->getInformalPurchaseReport(
            $this->company->id,
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString()
        );

        $this->assertEquals(200, $report['financials']['total_purchases']);
        $this->assertEquals(300, $report['financials']['change']);
    }
}
