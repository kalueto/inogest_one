<?php

namespace Tests\Feature;

use App\Models\Balance;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Movement;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $user;
    protected Supplier $supplier;
    protected InvoiceService $invoiceService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create([
            'name' => 'Test Company',
            'nif' => '123456789',
        ]);

        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);

        $this->supplier = Supplier::factory()->create([
            'company_id' => $this->company->id,
            'company_name' => 'Test Supplier',
        ]);

        $this->invoiceService = app(InvoiceService::class);

        $this->actingAs($this->user);
    }

    /** @test */
    public function it_creates_invoice_and_updates_balance()
    {
        $invoiceData = [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-001',
            'issue_date' => now()->toDateString(),
            'purchase_date' => now()->toDateString(),
            'items' => [
                [
                    'product_name' => 'Product A',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'Un',
                    'unit_price' => 100,
                ],
                [
                    'product_name' => 'Product B',
                    'category' => 'Bar',
                    'quantity' => 5,
                    'unit' => 'Kg',
                    'unit_price' => 200,
                ],
            ],
        ];

        // Criar balance inicial para o dia
        $initialBalance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 5000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 5000,
        ]);

        // Criar invoice
        $invoice = $this->invoiceService->createWithItems($invoiceData);

        // Assertions
        $this->assertInstanceOf(Invoice::class, $invoice);
        $this->assertEquals('INV-2026-001', $invoice->invoice_number);
        $this->assertEquals(2000, $invoice->total_amount); // (10*100) + (5*200) = 2000

        // Verificar que balance foi atualizado
        $balance = Balance::where('company_id', $this->company->id)
            ->whereDate('date', now()->toDateString())
            ->first();

        $this->assertNotNull($balance);
        $this->assertEquals(2000, $balance->total_purchases);
        $this->assertEquals(3000, $balance->final_balance); // 5000 - 2000 = 3000
    }

    /** @test */
    public function it_creates_invoice_and_updates_stock()
    {
        $invoiceData = [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-002',
            'issue_date' => now()->toDateString(),
            'items' => [
                [
                    'product_name' => 'Product C',
                    'category' => 'Pastelaria',
                    'quantity' => 20,
                    'unit' => 'Un',
                    'unit_price' => 50,
                ],
                [
                    'product_name' => 'Product D',
                    'category' => 'Padaria',
                    'quantity' => 15,
                    'unit' => 'Kg',
                    'unit_price' => 80,
                ],
            ],
        ];

        // Criar invoice
        $invoice = $this->invoiceService->createWithItems($invoiceData);

        // Verificar que produtos foram criados
        $productC = Product::where('company_id', $this->company->id)
            ->where('name', 'Product C')
            ->first();

        $productD = Product::where('company_id', $this->company->id)
            ->where('name', 'Product D')
            ->first();

        $this->assertNotNull($productC);
        $this->assertNotNull($productD);

        // Verificar stock (soma dos lotes)
        $this->assertEquals(20, $productC->lots()->sum('current_quantity'));
        $this->assertEquals(15, $productD->lots()->sum('current_quantity'));

        // Verificar que lotes foram criados
        $this->assertEquals(1, $productC->lots()->count());
        $this->assertEquals(1, $productD->lots()->count());
    }

    /** @test */
    public function it_creates_invoice_and_creates_movements()
    {
        $invoiceData = [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-003',
            'issue_date' => now()->toDateString(),
            'items' => [
                [
                    'product_name' => 'Product E',
                    'category' => 'Outros',
                    'quantity' => 30,
                    'unit' => 'Un',
                    'unit_price' => 25,
                ],
                [
                    'product_name' => 'Product F',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'L',
                    'unit_price' => 150,
                ],
            ],
        ];

        // Criar invoice
        $invoice = $this->invoiceService->createWithItems($invoiceData);

        // Verificar que movements foram criados
        $movements = Movement::where('company_id', $this->company->id)
            ->where('type', Movement::TYPE_ENTRY)
            ->get();

        $this->assertCount(2, $movements);

        // Verificar primeiro movement
        $movement1 = $movements->first();
        $this->assertEquals(Movement::TYPE_ENTRY, $movement1->type);
        $this->assertEquals(30, $movement1->quantity);
        $this->assertEquals(25, $movement1->unit_price);
        $this->assertEquals(750, $movement1->total); // 30 * 25
        $this->assertStringContainsString('INV-2026-003', $movement1->reference);

        // Verificar segundo movement
        $movement2 = $movements->last();
        $this->assertEquals(Movement::TYPE_ENTRY, $movement2->type);
        $this->assertEquals(10, $movement2->quantity);
        $this->assertEquals(150, $movement2->unit_price);
        $this->assertEquals(1500, $movement2->total); // 10 * 150
    }

    /** @test */
    public function it_creates_invoice_with_complete_integration()
    {
        // Criar balance inicial
        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 10000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 10000,
        ]);

        $invoiceData = [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-FULL',
            'issue_date' => now()->toDateString(),
            'items' => [
                [
                    'product_name' => 'Full Product A',
                    'category' => 'Cozinha',
                    'quantity' => 50,
                    'unit' => 'Un',
                    'unit_price' => 30,
                    'expiration_date' => now()->addMonths(6)->toDateString(),
                ],
                [
                    'product_name' => 'Full Product B',
                    'category' => 'Bar',
                    'quantity' => 25,
                    'unit' => 'L',
                    'unit_price' => 120,
                ],
            ],
        ];

        // Criar invoice
        $invoice = $this->invoiceService->createWithItems($invoiceData);

        // ASSERT 1: Invoice criada corretamente
        $this->assertEquals('INV-2026-FULL', $invoice->invoice_number);
        $this->assertEquals(4500, $invoice->total_amount); // (50*30) + (25*120) = 4500
        $this->assertEquals('DRAFT', $invoice->status);
        $this->assertCount(2, $invoice->items);

        // ASSERT 2: Balance atualizado
        $balance = Balance::where('company_id', $this->company->id)
            ->whereDate('date', now()->toDateString())
            ->first();

        $this->assertEquals(4500, $balance->total_purchases);
        $this->assertEquals(5500, $balance->final_balance); // 10000 - 4500 = 5500

        // ASSERT 3: Produtos criados
        $this->assertEquals(2, Product::where('company_id', $this->company->id)->count());

        // ASSERT 4: Stock atualizado
        $productA = Product::where('name', 'Full Product A')->first();
        $productB = Product::where('name', 'Full Product B')->first();

        $this->assertEquals(50, $productA->lots()->sum('current_quantity'));
        $this->assertEquals(25, $productB->lots()->sum('current_quantity'));

        // ASSERT 5: Movements criados
        $movements = Movement::where('company_id', $this->company->id)
            ->where('type', Movement::TYPE_ENTRY)
            ->get();

        $this->assertCount(2, $movements);

        // Verificar totais dos movements
        $totalMovements = $movements->sum('total');
        $this->assertEquals(4500, $totalMovements);

        // ASSERT 6: Lotes criados com validade
        $lotA = $productA->lots()->first();
        $this->assertNotNull($lotA->expiration_date);
        $this->assertEquals(
            now()->addMonths(6)->toDateString(),
            $lotA->expiration_date->toDateString()
        );
    }

    /** @test */
    public function it_rolls_back_on_error()
    {
        // Criar balance inicial
        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 1000,
        ]);

        $invoiceData = [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-ERROR',
            'issue_date' => now()->toDateString(),
            'items' => [
                [
                    'product_name' => 'Error Product',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'Un',
                    'unit_price' => 100,
                ],
            ],
        ];

        // Contar registros antes
        $invoicesBefore = Invoice::count();
        $productsBefore = Product::count();
        $movementsBefore = Movement::count();

        try {
            // Forçar erro removendo campo obrigatório
            unset($invoiceData['invoice_number']);
            $this->invoiceService->createWithItems($invoiceData);
            $this->fail('Deveria ter lançado exceção');
        } catch (\Exception $e) {
            // Esperado
        }

        // Verificar que nada foi criado (rollback completo)
        $this->assertEquals($invoicesBefore, Invoice::count());
        $this->assertEquals($productsBefore, Product::count());
        $this->assertEquals($movementsBefore, Movement::count());

        // Balance não deve ter sido alterado
        $balance = Balance::where('company_id', $this->company->id)->first();
        $this->assertEquals(0, $balance->total_purchases);
        $this->assertEquals(1000, $balance->final_balance);
    }
}
