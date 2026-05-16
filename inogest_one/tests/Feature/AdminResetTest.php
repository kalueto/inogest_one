<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use App\Models\Audit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminResetTest extends TestCase
{
    use RefreshDatabase;

    protected $superAdmin;
    protected $regularUser;
    protected $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => $this->company->id
        ]);
        $this->regularUser = User::factory()->create([
            'role' => 'user',
            'company_id' => $this->company->id
        ]);

        Storage::fake('local');
    }

    /** @test */
    public function only_super_admin_can_access_reset_page()
    {
        $response = $this->actingAs($this->regularUser)->get(route('admin.reset.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.reset.index'));
        $response->assertStatus(200);
    }

    /** @test */
    public function reset_requires_confirmation_string()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.reset.module', 'stock'), [
            'company_id' => $this->company->id,
            'confirmation' => 'WRONG STRING'
        ]);

        $response->assertSessionHas('error', 'A confirmação deve ser exatamente "CONFIRMAR RESET".');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    /** @test */
    public function super_admin_can_reset_stock_module()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        
        $response = $this->actingAs($this->superAdmin)->post(route('admin.reset.module', 'stock'), [
            'company_id' => $this->company->id,
            'confirmation' => 'CONFIRMAR RESET'
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        
        // Verify Audit
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'action' => Audit::ACTION_RESET,
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_reset_all_data()
    {
        $product = Product::factory()->create(['company_id' => $this->company->id]);
        // Add other models if necessary
        
        $response = $this->actingAs($this->superAdmin)->post(route('admin.reset.all'), [
            'company_id' => $this->company->id,
            'confirmation' => 'CONFIRMAR RESET'
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        // Verify Backup
        $directories = Storage::directories("backups/{$this->company->id}");
        $this->assertNotEmpty($directories);
        
        // Verify Audit
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'action' => Audit::ACTION_RESET,
            'audit_note' => "Reset executado no módulo all. Registros apagados: products: 1, lots: 0, movements: 0, balances: 0, invoices: 0, internal_requests: 0"
        ]);
    }
}
