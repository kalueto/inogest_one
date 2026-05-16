<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\PurchaseRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuVisibilityTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function super_admin_sees_all_sections()
    {
        $company = Company::factory()->create(['plan' => 'platina']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => $company->id
        ]);

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Super Admin');
        $response->assertSee('Backup e Recuperação');
        $response->assertSee('Fichas Técnicas');
    }

    /** @test */
    public function admin_without_production_control_plan_sees_fichas_disabled()
    {
        $company = Company::factory()->create(['plan' => 'cobre']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Fichas Técnicas');
        $response->assertSee('PRO');
        $response->assertSee('Disponível no plano Ouro');
    }

    /** @test */
    public function admin_with_production_control_plan_sees_fichas_enabled()
    {
        $company = Company::factory()->create(['plan' => 'ouro']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Fichas Técnicas');
        $response->assertDontSee('PRO');
    }

    /** @test */
    public function admin_sees_allowed_sections_based_on_plan()
    {
        $company = Company::factory()->create(['plan' => 'cobre']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Super Admin');
    }

    /** @test */
    public function menu_badges_endpoint_returns_counts()
    {
        $company = Company::factory()->create(['plan' => 'cobre']);
        $user = User::factory()->create(['company_id' => $company->id]);
        
        PurchaseRequest::factory()->count(3)->create([
            'company_id' => $company->id,
            'status' => 'pendente'
        ]);

        $response = $this->actingAs($user)->getJson('/api/menu/badges');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'purchase_requests_pending',
            'purchase_plans_pending',
            'internal_requests_pending'
        ]);
        $response->assertJson(['purchase_requests_pending' => 3]);
    }

    /** @test */
    public function plan_has_module_helper_works_correctly()
    {
        $company = Company::factory()->create(['plan' => 'cobre']);
        
        $this->assertTrue(plan_has_module($company, 'stock'));
        $this->assertFalse(plan_has_module($company, 'production_control'));
        
        $companyOuro = Company::factory()->create(['plan' => 'ouro']);
        $this->assertTrue(plan_has_module($companyOuro, 'production_control'));
    }

    /** @test */
    public function feature_enabled_helper_works()
    {
        $this->assertTrue(feature_enabled('production_control'));
        $this->assertFalse(feature_enabled('non_existent_feature'));
    }
    
    /** @test */
    public function bom_route_accessible_with_production_control_plan()
    {
        $company = Company::factory()->create(['plan' => 'ouro']);
        $user = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id
        ]);

        $response = $this->actingAs($user)->get(route('bom.index'));

        $response->assertStatus(200);
    }
    
    /** @test */
    public function super_admin_without_company_has_access_to_all_modules()
    {
        $this->assertTrue(plan_has_module(null, 'production_control'));
        $this->assertTrue(plan_has_module(null, 'sales_mirror'));
        $this->assertTrue(plan_has_module(null, 'any_module'));
    }
}
