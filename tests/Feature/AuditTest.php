<?php

namespace Tests\Feature;

use App\Models\Audit;
use App\Models\Balance;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\InternalRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function audit_is_created_when_balance_is_registered()
    {
        $this->actingAs($this->user);

        $response = $this->post(route('balances.store'), [
            'company_id' => $this->company->id,
            'date' => now()->toDateString(),
            'initial_balance' => 10000,
            'transferred_amount' => 5000,
        ]);

        $response->assertRedirect(route('balances.index'));

        // Assert audit was created
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'auditable_type' => Balance::class,
            'action' => Audit::ACTION_REGISTERED,
            'actor_id' => $this->user->id,
        ]);

        $audit = Audit::where('auditable_type', Balance::class)->first();
        $this->assertNotNull($audit);
        $this->assertEquals($this->user->id, $audit->actor_id);
        $this->assertEquals($this->user->role, $audit->actor_role);
        $this->assertStringContainsString('Saldo registrado', $audit->audit_note);
    }

    /** @test */
    public function audit_service_records_created_action()
    {
        $balance = Balance::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $audit = AuditService::recordCreated($balance, 'Test note');

        $this->assertDatabaseHas('audits', [
            'id' => $audit->id,
            'auditable_type' => Balance::class,
            'auditable_id' => $balance->id,
            'action' => Audit::ACTION_CREATED,
            'audit_note' => 'Test note',
        ]);
    }

    /** @test */
    public function audit_service_records_updated_action_with_before_and_after()
    {
        $balance = Balance::factory()->create([
            'company_id' => $this->company->id,
            'initial_balance' => 1000,
        ]);

        $before = $balance->getAttributes();
        $balance->update(['initial_balance' => 2000]);

        $audit = AuditService::recordUpdated($balance, $before, 'Updated balance');

        $this->assertDatabaseHas('audits', [
            'id' => $audit->id,
            'action' => Audit::ACTION_UPDATED,
        ]);

        $this->assertNotNull($audit->before);
        $this->assertNotNull($audit->after);
        $this->assertEquals(1000, $audit->before['initial_balance']);
        $this->assertEquals(2000, $audit->after['initial_balance']);
    }

    /** @test */
    public function audit_service_records_approved_action()
    {
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'approved',
        ]);

        $audit = AuditService::recordApproved($request, 'Requisition approved');

        $this->assertDatabaseHas('audits', [
            'auditable_type' => InternalRequest::class,
            'auditable_id' => $request->id,
            'action' => Audit::ACTION_APPROVED,
        ]);
    }

    /** @test */
    public function audit_service_records_rejected_action_with_reason()
    {
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'status' => 'rejected',
        ]);

        $audit = AuditService::recordRejected($request, 'Stock insuficiente');

        $this->assertDatabaseHas('audits', [
            'auditable_type' => InternalRequest::class,
            'action' => Audit::ACTION_REJECTED,
        ]);

        $this->assertStringContainsString('Stock insuficiente', $audit->audit_note);
    }

    /** @test */
    public function audit_resolves_company_id_from_model()
    {
        $balance = Balance::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $audit = AuditService::recordCreated($balance);

        $this->assertEquals($this->company->id, $audit->company_id);
    }

    /** @test */
    public function audit_handles_null_company_id_with_note()
    {
        // Create model without company_id
        $user = User::factory()->create(['company_id' => null]);

        $audit = AuditService::record(
            auditable: $user,
            action: Audit::ACTION_CREATED,
            actor: null
        );

        $this->assertNull($audit->company_id);
        $this->assertStringContainsString('global', strtolower($audit->audit_note));
    }

    /** @test */
    public function audit_captures_ip_and_user_agent()
    {
        $this->actingAs($this->user);

        $balance = Balance::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $audit = AuditService::recordCreated($balance);

        $this->assertNotNull($audit->ip_address);
        $this->assertNotNull($audit->user_agent);
    }

    /** @test */
    public function audit_get_changes_returns_differences()
    {
        $before = ['initial_balance' => 1000, 'final_balance' => 1000];
        $after = ['initial_balance' => 2000, 'final_balance' => 1500];

        $audit = Audit::factory()->create([
            'before' => $before,
            'after' => $after,
        ]);

        $changes = $audit->getChanges();

        $this->assertArrayHasKey('initial_balance', $changes);
        $this->assertEquals(1000, $changes['initial_balance']['old']);
        $this->assertEquals(2000, $changes['initial_balance']['new']);
    }

    /** @test */
    public function audit_get_history_returns_model_audits()
    {
        $balance = Balance::factory()->create([
            'company_id' => $this->company->id,
        ]);

        AuditService::recordCreated($balance);
        AuditService::recordUpdated($balance, $balance->getAttributes());
        AuditService::recordUpdated($balance, $balance->getAttributes());

        $history = AuditService::getHistory($balance);

        $this->assertCount(3, $history);
    }

    /** @test */
    public function audit_scopes_work_correctly()
    {
        $balance = Balance::factory()->create(['company_id' => $this->company->id]);
        
        AuditService::recordCreated($balance);
        AuditService::recordUpdated($balance, $balance->getAttributes());

        // Test forModel scope
        $audits = Audit::forModel(Balance::class, $balance->id)->get();
        $this->assertCount(2, $audits);

        // Test byAction scope
        $created = Audit::byAction(Audit::ACTION_CREATED)->get();
        $this->assertCount(1, $created);

        // Test byActor scope
        $this->actingAs($this->user);
        AuditService::recordCreated($balance);
        
        $byActor = Audit::byActor($this->user->id)->get();
        $this->assertGreaterThanOrEqual(1, $byActor->count());
    }
}
