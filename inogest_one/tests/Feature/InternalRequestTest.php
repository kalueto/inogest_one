<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\Product;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalRequestTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $requester;
    protected User $manager;
    protected Product $product;
    protected Lot $lot;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup company
        $this->company = Company::factory()->create();

        // Setup users
        $this->requester = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'user',
        ]);

        $this->manager = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'manager',
        ]);

        // Setup product with stock
        $this->product = Product::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Produto Teste',
            'is_active' => true,
        ]);

        // Create lot with stock
        $this->lot = Lot::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $this->product->id,
            'lot_number' => 'LOT-001',
            'initial_quantity' => 100,
            'current_quantity' => 100,
        ]);
    }

    /** @test */
    public function user_can_create_requisition()
    {
        $this->actingAs($this->requester);

        $response = $this->post(route('internal-requests.store'), [
            'company_id' => $this->company->id,
            'department' => 'Produção',
            'notes' => 'Requisição de teste',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 10,
                    'notes' => 'Item de teste',
                ],
            ],
        ]);

        $response->assertRedirect(route('internal-requests.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('internal_requests', [
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'department' => 'Produção',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('internal_request_items', [
            'product_id' => $this->product->id,
            'quantity_requested' => 10,
        ]);
    }

    /** @test */
    public function user_cannot_create_multiple_pending_requisitions()
    {
        $this->actingAs($this->requester);

        // Create first requisition
        InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
        ]);

        // Try to create second requisition
        $response = $this->post(route('internal-requests.store'), [
            'company_id' => $this->company->id,
            'department' => 'Produção',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('pendente', session('error'));
    }

    /** @test */
    public function manager_can_approve_requisition_with_sufficient_stock()
    {
        $this->actingAs($this->manager);

        // Create requisition
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
            'department' => 'Produção',
        ]);

        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_requested' => 50,
        ]);

        // Approve requisition
        $response = $this->post(route('internal-requests.approve', $request));

        $response->assertRedirect(route('internal-requests.show', $request));
        $response->assertSessionHas('success');

        // Assert request is approved
        $this->assertDatabaseHas('internal_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'approved_by' => $this->manager->id,
        ]);

        // Assert stock was decreased
        $this->assertEquals(50, $this->lot->fresh()->current_quantity);

        // Assert movement was created
        $this->assertDatabaseHas('movements', [
            'company_id' => $this->company->id,
            'product_id' => $this->product->id,
            'lot_id' => $this->lot->id,
            'type' => Movement::TYPE_EXIT,
            'quantity' => 50,
            'user_id' => $this->manager->id,
        ]);

        // Assert item was approved
        $this->assertDatabaseHas('internal_request_items', [
            'internal_request_id' => $request->id,
            'quantity_approved' => 50,
        ]);
    }

    /** @test */
    public function manager_cannot_approve_requisition_with_insufficient_stock()
    {
        $this->actingAs($this->manager);

        // Create requisition with quantity greater than stock
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
            'department' => 'Produção',
        ]);

        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_requested' => 150, // More than available (100)
        ]);

        // Try to approve
        $response = $this->post(route('internal-requests.approve', $request));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        
        $errorMessage = session('error');
        $this->assertStringContainsString('Stock insuficiente', $errorMessage);
        $this->assertStringContainsString('Produto Teste', $errorMessage);
        $this->assertStringContainsString('Solicitado 150', $errorMessage);
        $this->assertStringContainsString('Disponível 100', $errorMessage);
        $this->assertStringContainsString('Faltam 50', $errorMessage);

        // Assert request is still pending
        $this->assertDatabaseHas('internal_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);

        // Assert stock was not changed
        $this->assertEquals(100, $this->lot->fresh()->current_quantity);

        // Assert no movement was created
        $this->assertDatabaseMissing('movements', [
            'product_id' => $this->product->id,
            'type' => Movement::TYPE_EXIT,
        ]);
    }

    /** @test */
    public function approval_uses_fifo_when_multiple_lots_exist()
    {
        $this->actingAs($this->manager);

        // Create second lot (newer)
        $lot2 = Lot::factory()->create([
            'company_id' => $this->company->id,
            'product_id' => $this->product->id,
            'lot_number' => 'LOT-002',
            'initial_quantity' => 50,
            'current_quantity' => 50,
            'created_at' => now()->addDay(), // Newer lot
        ]);

        // Create requisition for 120 units (will use both lots)
        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
        ]);

        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_requested' => 120,
        ]);

        // Approve
        $response = $this->post(route('internal-requests.approve', $request));

        $response->assertSessionHas('success');

        // Assert first lot (older) was fully consumed
        $this->assertEquals(0, $this->lot->fresh()->current_quantity);

        // Assert second lot (newer) has remaining stock
        $this->assertEquals(30, $lot2->fresh()->current_quantity);

        // Assert two movements were created (one per lot)
        $this->assertEquals(2, Movement::where('product_id', $this->product->id)
            ->where('type', Movement::TYPE_EXIT)
            ->count());
    }

    /** @test */
    public function manager_can_reject_requisition()
    {
        $this->actingAs($this->manager);

        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
        ]);

        $response = $this->post(route('internal-requests.reject', $request), [
            'rejection_reason' => 'Produto não disponível no momento',
        ]);

        $response->assertRedirect(route('internal-requests.show', $request));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('internal_requests', [
            'id' => $request->id,
            'status' => 'rejected',
        ]);

        // Assert notes contain rejection reason
        $request->refresh();
        $this->assertStringContainsString('MOTIVO REJEIÇÃO', $request->notes);
        $this->assertStringContainsString('Produto não disponível', $request->notes);
    }

    /** @test */
    public function regular_user_cannot_approve_requisition()
    {
        $this->actingAs($this->requester);

        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
        ]);

        $response = $this->post(route('internal-requests.approve', $request));

        $response->assertStatus(403);
    }

    /** @test */
    public function cannot_approve_already_approved_requisition()
    {
        $this->actingAs($this->manager);

        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'approved',
            'approved_by' => $this->manager->id,
        ]);

        $response = $this->post(route('internal-requests.approve', $request));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('pendentes', session('error'));
    }

    /** @test */
    public function movements_contain_correct_reference_and_metadata()
    {
        $this->actingAs($this->manager);

        $request = InternalRequest::factory()->create([
            'company_id' => $this->company->id,
            'requested_by' => $this->requester->id,
            'status' => 'pending',
            'department' => 'Produção',
        ]);

        InternalRequestItem::factory()->create([
            'company_id' => $this->company->id,
            'internal_request_id' => $request->id,
            'product_id' => $this->product->id,
            'quantity_requested' => 25,
        ]);

        $this->post(route('internal-requests.approve', $request));

        $movement = Movement::where('product_id', $this->product->id)->first();

        $this->assertNotNull($movement);
        $this->assertEquals(Movement::TYPE_EXIT, $movement->type);
        $this->assertEquals(25, $movement->quantity);
        $this->assertEquals($this->manager->id, $movement->user_id);
        $this->assertEquals($this->manager->id, $movement->approved_by);
        $this->assertEquals('Produção', $movement->area);
        $this->assertStringContainsString('REQ-', $movement->reference);
        $this->assertStringContainsString('LOT-001', $movement->notes);
    }
}
