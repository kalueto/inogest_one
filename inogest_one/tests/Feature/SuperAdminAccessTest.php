<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Company;
use App\Models\Profile;
use App\Models\Area;
use App\Models\Product;
use App\Models\PurchaseRequest;
use App\Models\PurchasePlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $regularUser;
    protected Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar empresa
        $this->company = Company::create([
            'name' => 'Test Company',
            'slug' => 'test-company',
            'nif' => '123456789',
            'email' => 'test@company.com',
            'phone' => '923456789',
            'status' => 'active',
        ]);

        // Definir contexto da empresa para os testes
        app()->instance('current_company_id', $this->company->id);

        // Criar Super Admin
        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'company_id' => null, // Super admin não tem empresa
            'is_active' => true,
        ]);

        // Criar perfil regular
        $profile = Profile::create([
            'company_id' => $this->company->id,
            'name' => 'Gestor',
            'role' => 'gestor',
            'permissions' => [],
            'created_by' => $this->superAdmin->id, // Criado pelo super admin
        ]);

        // Criar usuário regular
        $this->regularUser = User::create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'gestor', // Role válido no check constraint
            'company_id' => $this->company->id,
            'profile_id' => $profile->id,
            'is_active' => true,
        ]);
    }

    /** @test */
    public function super_admin_can_access_admin_dashboard()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    /** @test */
    public function super_admin_can_access_purchase_plans_dashboard()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('purchase-plans.dashboard'));

        $response->assertStatus(200);
    }

    /** @test */
    public function super_admin_can_access_purchase_requests_index()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('purchase-requests.index'));

        $response->assertStatus(200);
    }

    /** @test */
    public function super_admin_can_validate_purchase_request()
    {
        // Setup
        app()->instance('current_company_id', $this->company->id);

        $area = Area::create([
            'company_id' => $this->company->id,
            'name' => 'Test Area',
            'code' => 'TEST',
            'responsible' => 'Test User',
            'budget' => 100000,
            'is_active' => true,
        ]);

        $product = Product::create([
            'company_id' => $this->company->id,
            'name' => 'Test Product',
            'sku' => 'TEST001',
            'unit' => 'un',
            'unit_price' => 100,
            'min_stock' => 10,
            'max_stock' => 100,
        ]);

        $request = PurchaseRequest::create([
            'company_id' => $this->company->id,
            'user_id' => $this->regularUser->id,
            'area_id' => $area->id,
            'code' => 'REQ-001',
            'status' => 'pendente',
            'priority' => 'normal',
            'total_estimado' => 1000,
        ]);

        // Test
        $response = $this->actingAs($this->superAdmin)
            ->patch(route('purchase-requests.validate', $request));

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** @test */
    public function regular_user_cannot_access_admin_dashboard()
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /** @test */
    public function regular_user_cannot_access_purchase_plans_dashboard()
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('purchase-plans.dashboard'));

        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_sees_all_companies_data()
    {
        // Criar segunda empresa
        $company2 = Company::create([
            'name' => 'Test Company 2',
            'slug' => 'test-company-2',
            'nif' => '987654321',
            'email' => 'test2@company.com',
            'phone' => '923456788',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Test Company');
        $response->assertSee('Test Company 2');
    }

    /** @test */
    public function super_admin_can_filter_by_company()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.dashboard', ['company_id' => $this->company->id]));

        $response->assertStatus(200);
        $response->assertViewHas('companyId', $this->company->id);
    }

    /** @test */
    public function super_admin_can_access_all_module_routes()
    {
        $routes = [
            'dashboard',
            'products.index',
            'suppliers.index',
            'invoices.index',
            'movements.index',
            'balances.index',
            'cash-boxes.index',
            'internal-requests.index',
            'purchase-requests.index',
            'purchase-plans.index',
            'users.index',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($this->superAdmin)
                ->get(route($route));

            $this->assertTrue(
                in_array($response->status(), [200, 302]),
                "Super Admin should access route: {$route} (got {$response->status()})"
            );
        }
    }
}
