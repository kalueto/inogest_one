<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_dashboard(): void
    {
        $company = Company::factory()->create();
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    public function test_regular_user_cannot_access_dashboard(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $user = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_dashboard_counts_are_returned(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        // Definir contexto de empresa para evitar erro do BelongsToCompany
        app()->instance('current_company_id', $company->id);

        // Criar dados de teste
        Invoice::factory()->count(3)->create(['company_id' => $company->id]);
        Product::factory()->count(5)->create(['company_id' => $company->id]);
        
        // Criar movements sem lot_id
        for ($i = 0; $i < 7; $i++) {
            Movement::create([
                'company_id' => $company->id,
                'product_id' => Product::factory()->create(['company_id' => $company->id])->id,
                'lot_id' => null,
                'type' => Movement::TYPE_ENTRY,
                'quantity' => 10,
                'unit_price' => 100,
                'total' => 1000,
                'balance_after' => 10,
                'user_id' => User::factory()->create(['company_id' => $company->id, 'role' => 'admin'])->id,
            ]);
        }

        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        
        $stats = $response->viewData('stats');
        $this->assertGreaterThanOrEqual(1, $stats['total_companies']);
        $this->assertEquals(3, $stats['total_invoices']);
        $this->assertGreaterThanOrEqual(5, $stats['total_products']);
        $this->assertEquals(7, $stats['total_movements']);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }
}
