<?php

namespace Tests\Feature;

use App\Models\Balance;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use App\Services\ResetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResetGlobalTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected Company $company;
    protected ResetService $resetService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        
        $this->superAdmin = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'super_admin',
        ]);

        $this->resetService = new ResetService();
    }

    /** @test */
    public function reset_global_deletes_all_company_data()
    {
        // Criar dados de teste
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        $lot = Lot::factory()->create(['company_id' => $this->company->id, 'product_id' => $product->id]);
        $movement = Movement::factory()->create(['company_id' => $this->company->id, 'product_id' => $product->id]);
        $invoice = Invoice::factory()->create(['company_id' => $this->company->id]);
        $balance = Balance::factory()->create(['company_id' => $this->company->id]);
        
        $internalRequest = InternalRequest::factory()->create(['company_id' => $this->company->id]);
        $internalRequestItem = InternalRequestItem::factory()->create([
            'internal_request_id' => $internalRequest->id,
            'product_id' => $product->id,
        ]);

        // Verificar que dados existem
        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('lots', ['id' => $lot->id]);
        $this->assertDatabaseHas('movements', ['id' => $movement->id]);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id]);
        $this->assertDatabaseHas('balances', ['id' => $balance->id]);
        $this->assertDatabaseHas('internal_requests', ['id' => $internalRequest->id]);
        $this->assertDatabaseHas('internal_request_items', ['id' => $internalRequestItem->id]);

        // Executar reset global
        $counts = $this->resetService->resetAll($this->company->id);

        // Verificar contadores
        $this->assertEquals(1, $counts['products']);
        $this->assertEquals(1, $counts['lots']);
        $this->assertEquals(1, $counts['movements']);
        $this->assertEquals(1, $counts['invoices']);
        $this->assertEquals(1, $counts['balances']);
        $this->assertEquals(1, $counts['internal_requests']);

        // Verificar que dados foram deletados
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('lots', ['id' => $lot->id]);
        $this->assertDatabaseMissing('movements', ['id' => $movement->id]);
        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
        $this->assertDatabaseMissing('balances', ['id' => $balance->id]);
        $this->assertDatabaseMissing('internal_requests', ['id' => $internalRequest->id]);
        $this->assertDatabaseMissing('internal_request_items', ['id' => $internalRequestItem->id]);
    }

    /** @test */
    public function reset_global_does_not_affect_other_companies()
    {
        $otherCompany = Company::factory()->create();
        
        // Criar dados para empresa alvo
        Product::factory()->create(['company_id' => $this->company->id]);
        
        // Criar dados para outra empresa
        $otherProduct = Product::factory()->create(['company_id' => $otherCompany->id]);

        // Executar reset apenas na empresa alvo
        $this->resetService->resetAll($this->company->id);

        // Verificar que dados da empresa alvo foram deletados
        $this->assertEquals(0, Product::where('company_id', $this->company->id)->count());

        // Verificar que dados de outra empresa permanecem
        $this->assertDatabaseHas('products', ['id' => $otherProduct->id]);
        $this->assertEquals(1, Product::where('company_id', $otherCompany->id)->count());
    }

    /** @test */
    public function reset_global_handles_empty_data_gracefully()
    {
        // Executar reset sem dados
        $counts = $this->resetService->resetAll($this->company->id);

        // Verificar que retorna zeros
        $this->assertEquals(0, $counts['products']);
        $this->assertEquals(0, $counts['lots']);
        $this->assertEquals(0, $counts['movements']);
        $this->assertEquals(0, $counts['invoices']);
        $this->assertEquals(0, $counts['balances']);
        $this->assertEquals(0, $counts['internal_requests']);
    }

    /** @test */
    public function reset_global_deletes_internal_request_items_via_relationship()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        $internalRequest = InternalRequest::factory()->create(['company_id' => $this->company->id]);
        
        $item1 = InternalRequestItem::factory()->create([
            'internal_request_id' => $internalRequest->id,
            'product_id' => $product->id,
        ]);
        
        $item2 = InternalRequestItem::factory()->create([
            'internal_request_id' => $internalRequest->id,
            'product_id' => $product->id,
        ]);

        // Verificar que items existem
        $this->assertEquals(2, InternalRequestItem::where('internal_request_id', $internalRequest->id)->count());

        // Executar reset
        $this->resetService->resetAll($this->company->id);

        // Verificar que items foram deletados via relacionamento
        $this->assertDatabaseMissing('internal_request_items', ['id' => $item1->id]);
        $this->assertDatabaseMissing('internal_request_items', ['id' => $item2->id]);
        $this->assertEquals(0, InternalRequestItem::count());
    }

    /** @test */
    public function reset_global_via_controller_requires_super_admin()
    {
        $regularUser = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'user',
        ]);

        $this->company->update(['status' => 'active']);

        $response = $this->actingAs($regularUser)
            ->post(route('admin.reset.all'), [
                'company_id' => $this->company->id,
                'confirmation' => 'CONFIRMAR RESET',
            ]);

        $response->assertForbidden();
    }

    /** @test */
    public function reset_global_via_controller_requires_confirmation()
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.reset.all'), [
                'company_id' => $this->company->id,
                'confirmation' => 'WRONG',
            ]);

        $response->assertSessionHas('error');
        $response->assertRedirect();
    }

    /** @test */
    public function reset_global_via_controller_succeeds_with_valid_data()
    {
        Product::factory()->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.reset.all'), [
                'company_id' => $this->company->id,
                'confirmation' => 'CONFIRMAR RESET',
            ]);

        $response->assertSessionHas('success');
        $response->assertRedirect();
        
        $this->assertEquals(0, Product::where('company_id', $this->company->id)->count());
    }

    /** @test */
    public function reset_global_handles_null_values_in_backup()
    {
        // Criar produto com valores NULL opcionais
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
            'barcode' => null,
        ]);

        // Executar reset (que faz backup)
        $counts = $this->resetService->resetAll($this->company->id);

        // Verificar que não houve erro
        $this->assertEquals(1, $counts['products']);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
