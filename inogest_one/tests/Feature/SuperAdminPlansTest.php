<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\PurchasePlan;
use App\Models\PurchaseRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminPlansTest extends TestCase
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
    public function super_admin_can_list_all_plans()
    {
        PurchasePlan::factory()->count(5)->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.plans.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.plans.index');
        $response->assertViewHas('plans');
    }

    /** @test */
    public function super_admin_can_view_plan_details()
    {
        $plan = PurchasePlan::factory()->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.plans.show', $plan));

        $response->assertStatus(200);
        $response->assertViewIs('admin.plans.show');
        $response->assertViewHas('plan');
    }

    /** @test */
    public function super_admin_can_force_approve_plan()
    {
        $plan = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'pendente'
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-approve', $plan));

        $response->assertRedirect();
        $this->assertDatabaseHas('purchase_plans', [
            'id' => $plan->id,
            'status' => 'aprovado'
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'plan_force_approved',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_force_reject_plan()
    {
        $plan = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'pendente'
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-reject', $plan), [
            'rejection_reason' => 'Orçamento insuficiente'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('purchase_plans', [
            'id' => $plan->id,
            'status' => 'rejeitado'
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'plan_force_rejected',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_force_start_purchasing()
    {
        $plan = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'aprovado'
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-start-purchasing', $plan));

        $response->assertRedirect();
        $this->assertDatabaseHas('purchase_plans', [
            'id' => $plan->id,
            'status' => 'em_compra'
        ]);
    }

    /** @test */
    public function super_admin_can_force_complete_plan()
    {
        $plan = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'em_compra'
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-complete', $plan));

        $response->assertRedirect();
        $this->assertDatabaseHas('purchase_plans', [
            'id' => $plan->id,
            'status' => 'concluido'
        ]);
    }

    /** @test */
    public function super_admin_can_delete_plan()
    {
        $plan = PurchasePlan::factory()->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->delete(route('admin.plans.destroy', $plan));

        $response->assertRedirect();
        $this->assertSoftDeleted('purchase_plans', ['id' => $plan->id]);
    }

    /** @test */
    public function regular_user_cannot_access_plan_management()
    {
        $response = $this->actingAs($this->regularUser)->get(route('admin.plans.index'));
        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_can_filter_plans_by_company()
    {
        $company2 = Company::factory()->create();
        
        PurchasePlan::factory()->count(3)->create(['company_id' => $this->company->id]);
        PurchasePlan::factory()->count(2)->create(['company_id' => $company2->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.plans.index', [
            'company_id' => $this->company->id
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('companyId', $this->company->id);
    }

    /** @test */
    public function audit_is_recorded_for_plan_actions()
    {
        $plan = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'pendente'
        ]);

        // Force approve
        $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-approve', $plan));

        $this->assertDatabaseHas('audits', [
            'action' => 'plan_force_approved',
            'actor_id' => $this->superAdmin->id
        ]);

        // Force reject
        $plan2 = PurchasePlan::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'pendente'
        ]);

        $this->actingAs($this->superAdmin)->patch(route('admin.plans.force-reject', $plan2), [
            'rejection_reason' => 'Teste'
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'plan_force_rejected',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_view_consolidated_requests_in_plan()
    {
        $plan = PurchasePlan::factory()->create(['company_id' => $this->company->id]);
        
        PurchaseRequest::factory()->count(3)->create([
            'company_id' => $this->company->id,
            'purchase_plan_id' => $plan->id
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.plans.show', $plan));

        $response->assertStatus(200);
        $response->assertViewHas('plan');
    }
}
