<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Product;
use App\Models\PurchasePlan;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuperAdminIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected $superAdmin;
    protected $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => $this->company->id
        ]);

        Storage::fake('local');
    }

    /** @test */
    public function super_admin_complete_workflow()
    {
        // 1. Acessar Dashboard
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('stats');

        // 2. Criar nova empresa
        $response = $this->actingAs($this->superAdmin)->post(route('admin.companies.store'), [
            'name' => 'Empresa Teste',
            'slug' => 'empresa-teste',
            'nif' => '123456789',
            'email' => 'teste@empresa.com',
            'phone' => '923456789',
            'address' => 'Luanda',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.companies.index'));
        $newCompany = Company::where('slug', 'empresa-teste')->first();
        $this->assertNotNull($newCompany);

        // 3. Criar produtos para a empresa
        Product::factory()->count(5)->create(['company_id' => $newCompany->id]);

        // 4. Criar backup da empresa
        $response = $this->actingAs($this->superAdmin)->post(route('admin.backups.create'), [
            'company_id' => $newCompany->id,
        ]);

        $response->assertRedirect(route('admin.backups.index'));
        $backups = BackupService::listBackups($newCompany->id);
        $this->assertNotEmpty($backups);

        // 5. Listar backups
        $response = $this->actingAs($this->superAdmin)->get(route('admin.backups.index'));
        $response->assertStatus(200);
        $response->assertViewHas('backups');

        // 6. Verificar auditoria
        $response = $this->actingAs($this->superAdmin)->get(route('admin.audit.index'));
        $response->assertStatus(200);

        // 7. Verificar que todas as ações foram auditadas
        $this->assertDatabaseHas('audits', [
            'action' => 'company_created',
            'actor_id' => $this->superAdmin->id
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'backup_created',
            'actor_id' => $this->superAdmin->id
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'dashboard_access',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_manage_multiple_companies()
    {
        $companies = Company::factory()->count(3)->create();

        foreach ($companies as $company) {
            // Criar produtos
            Product::factory()->count(2)->create(['company_id' => $company->id]);

            // Criar planos
            PurchasePlan::factory()->create(['company_id' => $company->id]);

            // Criar backup
            $result = BackupService::createBackup($company->id);
            $this->assertArrayHasKey('backup_name', $result);
        }

        // Verificar dashboard global
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('stats');

        // Verificar listagem de empresas
        $response = $this->actingAs($this->superAdmin)->get(route('admin.companies.index'));
        $response->assertStatus(200);

        // Verificar listagem de planos
        $response = $this->actingAs($this->superAdmin)->get(route('admin.plans.index'));
        $response->assertStatus(200);

        // Verificar listagem de backups
        $response = $this->actingAs($this->superAdmin)->get(route('admin.backups.index'));
        $response->assertStatus(200);
    }

    /** @test */
    public function super_admin_dashboard_shows_correct_metrics()
    {
        // Criar dados de teste
        Company::factory()->count(5)->create();
        Product::factory()->count(10)->create(['company_id' => $this->company->id]);
        PurchasePlan::factory()->count(3)->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        
        $stats = $response->viewData('stats');
        $this->assertArrayHasKey('total_companies', $stats);
        $this->assertArrayHasKey('total_products', $stats);
    }

    /** @test */
    public function super_admin_can_filter_dashboard_by_company()
    {
        $company2 = Company::factory()->create();
        
        Product::factory()->count(5)->create(['company_id' => $this->company->id]);
        Product::factory()->count(3)->create(['company_id' => $company2->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard', [
            'company_id' => $this->company->id
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('companyId', $this->company->id);
    }

    /** @test */
    public function super_admin_actions_are_isolated_by_company()
    {
        $company1 = Company::factory()->create();
        $company2 = Company::factory()->create();

        Product::factory()->count(3)->create(['company_id' => $company1->id]);
        Product::factory()->count(2)->create(['company_id' => $company2->id]);

        // Criar backup apenas da empresa 1
        $result = BackupService::createBackup($company1->id);
        
        // Verificar que backup contém apenas dados da empresa 1
        $this->assertEquals($company1->id, $result['metadata']['company_id']);

        // Verificar isolamento
        $backups1 = BackupService::listBackups($company1->id);
        $backups2 = BackupService::listBackups($company2->id);

        $this->assertCount(1, $backups1);
        $this->assertCount(0, $backups2);
    }

    /** @test */
    public function super_admin_menu_shows_all_sections()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Super Admin');
        $response->assertSee('Gestão de Empresas');
        $response->assertSee('Gestão de Planos');
        $response->assertSee('Backup e Recuperação');
        $response->assertSee('Auditoria');
    }

    /** @test */
    public function regular_user_cannot_access_any_super_admin_route()
    {
        $regularUser = User::factory()->create([
            'role' => 'user',
            'company_id' => $this->company->id
        ]);

        $routes = [
            'admin.dashboard',
            'admin.companies.index',
            'admin.plans.index',
            'admin.backups.index',
            'admin.audit.index',
            'admin.reset.index',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($regularUser)->get(route($route));
            $response->assertStatus(403);
        }
    }
}
