<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovementAreaSupplierTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function entry_shows_supplier_name_in_area_column()
    {
        $supplier = Supplier::factory()->create([
            'company_id' => $this->company->id,
            'company_name' => 'Coca-Cola Angola',
        ]);

        $invoice = Invoice::factory()->create([
            'company_id' => $this->company->id,
            'supplier_id' => $supplier->id,
        ]);

        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $lot = Lot::factory()->create([
            'company_id' => $this->company->id,
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
        ]);

        $movement = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'lot_id' => $lot->id,
            'type' => Movement::TYPE_ENTRY,
            'quantity' => 100,
        ]);

        $this->assertEquals('Coca-Cola Angola', $movement->area_or_supplier);
    }

    /** @test */
    public function exit_shows_area_name_in_area_column()
    {
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $movement = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'type' => Movement::TYPE_EXIT,
            'quantity' => 50,
            'area' => 'Bar',
        ]);

        $this->assertEquals('Bar', $movement->area_or_supplier);
    }

    /** @test */
    public function entry_without_supplier_shows_placeholder()
    {
        $invoice = Invoice::factory()->create([
            'company_id' => $this->company->id,
            'supplier_id' => null,
        ]);

        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $lot = Lot::factory()->create([
            'company_id' => $this->company->id,
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
        ]);

        $movement = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'lot_id' => $lot->id,
            'type' => Movement::TYPE_ENTRY,
            'quantity' => 100,
        ]);

        $this->assertEquals('Fornecedor não definido', $movement->area_or_supplier);
    }

    /** @test */
    public function exit_without_area_shows_placeholder()
    {
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $movement = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'type' => Movement::TYPE_EXIT,
            'quantity' => 50,
            'area' => null,
        ]);

        $this->assertEquals('Área não definida', $movement->area_or_supplier);
    }

    /** @test */
    public function movement_index_displays_supplier_for_entries()
    {
        $supplier = Supplier::factory()->create([
            'company_id' => $this->company->id,
            'company_name' => 'Refriango',
        ]);

        $invoice = Invoice::factory()->create([
            'company_id' => $this->company->id,
            'supplier_id' => $supplier->id,
        ]);

        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $lot = Lot::factory()->create([
            'company_id' => $this->company->id,
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
        ]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'lot_id' => $lot->id,
            'type' => Movement::TYPE_ENTRY,
            'quantity' => 200,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('movements.index'));

        $response->assertStatus(200);
        $response->assertSee('Refriango');
    }

    /** @test */
    public function movement_index_displays_area_for_exits()
    {
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'type' => Movement::TYPE_EXIT,
            'quantity' => 30,
            'area' => 'Cozinha',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('movements.index'));

        $response->assertStatus(200);
        $response->assertSee('Cozinha');
    }

    /** @test */
    public function adjustment_type_shows_area_or_na()
    {
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $movementWithArea = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'type' => Movement::TYPE_ADJUSTMENT,
            'quantity' => 10,
            'area' => 'Armazém',
        ]);

        $movementWithoutArea = Movement::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'type' => Movement::TYPE_ADJUSTMENT,
            'quantity' => 5,
            'area' => null,
        ]);

        $this->assertEquals('Armazém', $movementWithArea->area_or_supplier);
        $this->assertEquals('N/A', $movementWithoutArea->area_or_supplier);
    }
}
