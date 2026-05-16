<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminCompanyTest extends TestCase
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
    }

    /** @test */
    public function super_admin_can_list_companies()
    {
        Company::factory()->count(3)->create();

        $response = $this->actingAs($this->superAdmin)->get(route('admin.companies.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.companies.index');
        $response->assertViewHas('companies');
    }

    /** @test */
    public function super_admin_can_create_company()
    {
        $data = [
            'name' => 'Nova Empresa',
            'slug' => 'nova-empresa',
            'nif' => '123456789',
            'email' => 'contato@novaempresa.com',
            'phone' => '923456789',
            'address' => 'Luanda, Angola',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->superAdmin)->post(route('admin.companies.store'), $data);

        $response->assertRedirect(route('admin.companies.index'));
        $this->assertDatabaseHas('companies', ['slug' => 'nova-empresa']);
        
        $this->assertDatabaseHas('audits', [
            'action' => 'company_created',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_update_company()
    {
        $company = Company::factory()->create();

        $data = [
            'name' => 'Empresa Atualizada',
            'email' => 'novo@email.com',
            'phone' => '999999999',
        ];

        $response = $this->actingAs($this->superAdmin)->put(route('admin.companies.update', $company), $data);

        $response->assertRedirect(route('admin.companies.index'));
        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'name' => 'Empresa Atualizada',
            'email' => 'novo@email.com'
        ]);
    }

    /** @test */
    public function super_admin_can_soft_delete_company()
    {
        $company = Company::factory()->create();

        $response = $this->actingAs($this->superAdmin)->delete(route('admin.companies.destroy', $company));

        $response->assertRedirect(route('admin.companies.index'));
        $this->assertSoftDeleted('companies', ['id' => $company->id]);
        
        $this->assertDatabaseHas('audits', [
            'action' => 'company_deleted',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_view_company_details()
    {
        $company = Company::factory()->create();
        User::factory()->count(3)->create(['company_id' => $company->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.companies.show', $company));

        $response->assertStatus(200);
        $response->assertViewIs('admin.companies.show');
        $response->assertViewHas('company');
    }

    /** @test */
    public function super_admin_can_activate_company()
    {
        $company = Company::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.companies.activate', $company));

        $response->assertRedirect();
        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'status' => 'active'
        ]);
    }

    /** @test */
    public function regular_user_cannot_access_company_management()
    {
        $response = $this->actingAs($this->regularUser)->get(route('admin.companies.index'));
        $response->assertStatus(403);
    }

    /** @test */
    public function company_slug_must_be_unique()
    {
        Company::factory()->create(['slug' => 'empresa-teste']);

        $data = [
            'name' => 'Outra Empresa',
            'slug' => 'empresa-teste',
            'nif' => '987654321',
            'email' => 'outro@email.com',
        ];

        $response = $this->actingAs($this->superAdmin)->post(route('admin.companies.store'), $data);

        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function audit_is_recorded_for_company_actions()
    {
        $company = Company::factory()->create();

        // Create
        $this->actingAs($this->superAdmin)->post(route('admin.companies.store'), [
            'name' => 'Test Company',
            'slug' => 'test-company',
            'nif' => '111111111',
            'email' => 'test@company.com',
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'company_created',
            'actor_id' => $this->superAdmin->id
        ]);

        // Update
        $this->actingAs($this->superAdmin)->put(route('admin.companies.update', $company), [
            'name' => 'Updated Company',
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'company_updated',
            'actor_id' => $this->superAdmin->id
        ]);

        // Delete
        $this->actingAs($this->superAdmin)->delete(route('admin.companies.destroy', $company));

        $this->assertDatabaseHas('audits', [
            'action' => 'company_deleted',
            'actor_id' => $this->superAdmin->id
        ]);
    }
}
