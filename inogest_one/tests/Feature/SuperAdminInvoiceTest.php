<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminInvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $superAdmin;
    protected User $normalUser;
    protected Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar empresa
        $this->company = Company::factory()->create([
            'name' => 'Test Company',
            'nif' => '123456789',
            'status' => 'active',
        ]);

        // Criar Super Admin (sem company_id)
        $this->superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        // Criar usuário normal
        $this->normalUser = User::factory()->create([
            'name' => 'Normal User',
            'email' => 'user@test.com',
            'role' => 'user',
            'company_id' => $this->company->id,
        ]);

        // Criar fornecedor
        $this->supplier = Supplier::factory()->create([
            'company_id' => $this->company->id,
            'company_name' => 'Test Supplier',
        ]);
    }

    /** @test */
    public function super_admin_can_create_invoice_with_company_id_specified()
    {
        $this->actingAs($this->superAdmin);

        $response = $this->post(route('invoices.store'), [
            'company_id' => $this->company->id,
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-001',
            'issue_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_name' => 'Test Product',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'Un',
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('invoices', [
            'company_id' => $this->company->id,
            'invoice_number' => 'INV-2026-001',
            'status' => 'DRAFT',
        ]);
    }

    /** @test */
    public function super_admin_cannot_create_invoice_without_company_id()
    {
        $this->actingAs($this->superAdmin);

        $response = $this->post(route('invoices.store'), [
            // company_id omitido
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-002',
            'issue_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_name' => 'Test Product',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'Un',
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors();

        $this->assertDatabaseMissing('invoices', [
            'invoice_number' => 'INV-2026-002',
        ]);
    }

    /** @test */
    public function normal_user_can_create_invoice_without_specifying_company_id()
    {
        $this->actingAs($this->normalUser);

        $response = $this->post(route('invoices.store'), [
            // company_id não especificado - deve usar do usuário
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV-2026-003',
            'issue_date' => now()->format('Y-m-d'),
            'items' => [
                [
                    'product_name' => 'Test Product',
                    'category' => 'Cozinha',
                    'quantity' => 10,
                    'unit' => 'Un',
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('invoices', [
            'company_id' => $this->company->id,
            'invoice_number' => 'INV-2026-003',
            'status' => 'DRAFT',
        ]);
    }

    /** @test */
    public function super_admin_can_view_all_companies_invoices()
    {
        $this->actingAs($this->superAdmin);

        // Criar invoices para diferentes empresas
        $company2 = Company::factory()->create();
        
        Invoice::factory()->create([
            'company_id' => $this->company->id,
            'invoice_number' => 'INV-COMPANY1',
        ]);

        Invoice::factory()->create([
            'company_id' => $company2->id,
            'invoice_number' => 'INV-COMPANY2',
        ]);

        $response = $this->get(route('invoices.index'));

        $response->assertOk();
        $response->assertSee('INV-COMPANY1');
        $response->assertSee('INV-COMPANY2');
    }

    /** @test */
    public function normal_user_can_only_view_their_company_invoices()
    {
        $this->actingAs($this->normalUser);

        // Criar invoices para diferentes empresas
        $company2 = Company::factory()->create();
        
        Invoice::factory()->create([
            'company_id' => $this->company->id,
            'invoice_number' => 'INV-COMPANY1',
        ]);

        Invoice::factory()->create([
            'company_id' => $company2->id,
            'invoice_number' => 'INV-COMPANY2',
        ]);

        $response = $this->get(route('invoices.index'));

        $response->assertOk();
        $response->assertSee('INV-COMPANY1');
        $response->assertDontSee('INV-COMPANY2');
    }
}
