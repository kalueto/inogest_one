<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Company;
use App\Models\Audit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_audit_dashboard(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.audit.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.audit');
        $response->assertViewHas(['audits', 'companies', 'users', 'actions', 'stats']);
    }

    public function test_regular_user_cannot_access_audit_dashboard(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $user = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id,
        ]);

        $response = $this->actingAs($user)->get(route('admin.audit.index'));

        $response->assertStatus(403);
    }

    public function test_audit_dashboard_shows_statistics(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        // Criar alguns registros de auditoria
        Audit::factory()->count(5)->create([
            'action' => 'dashboard_access',
            'created_at' => now(),
        ]);

        Audit::factory()->count(3)->create([
            'action' => 'reset_all',
            'created_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.audit.index'));

        $response->assertStatus(200);
        
        $stats = $response->viewData('stats');
        $this->assertEquals(8, $stats['total']);
        $this->assertGreaterThanOrEqual(5, $stats['today']);
    }

    public function test_audit_can_be_filtered_by_company(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $company1 = Company::factory()->create(['status' => 'active']);
        $company2 = Company::factory()->create(['status' => 'active']);

        Audit::factory()->count(3)->create(['company_id' => $company1->id]);
        Audit::factory()->count(2)->create(['company_id' => $company2->id]);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.audit.index', ['company_id' => $company1->id]));

        $response->assertStatus(200);
        
        $audits = $response->viewData('audits');
        $this->assertEquals(3, $audits->total());
    }

    public function test_audit_can_be_filtered_by_action(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        Audit::factory()->count(3)->create(['action' => 'dashboard_access']);
        Audit::factory()->count(2)->create(['action' => 'reset_all']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.audit.index', ['action' => 'dashboard_access']));

        $response->assertStatus(200);
        
        $audits = $response->viewData('audits');
        $this->assertEquals(3, $audits->total());
    }

    public function test_audit_can_be_filtered_by_date_range(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        Audit::factory()->count(3)->create(['created_at' => now()]);
        Audit::factory()->count(2)->create(['created_at' => now()->subDays(10)]);

        $response = $this->actingAs($superAdmin)->get(route('admin.audit.index', [
            'start_date' => now()->subDays(1)->toDateString(),
            'end_date' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        
        $audits = $response->viewData('audits');
        $this->assertEquals(3, $audits->total());
    }

    public function test_audit_pdf_export_works(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        Audit::factory()->count(5)->create();

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.audit.export.pdf'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_audit_excel_export_works(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        Audit::factory()->count(5)->create();

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.audit.export.excel'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
