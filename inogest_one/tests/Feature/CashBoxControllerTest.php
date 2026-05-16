<?php

namespace Tests\Feature;

use App\Models\CashBox;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashBoxControllerTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $admin;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        
        $this->admin = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);

        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'user',
        ]);
    }

    /** @test */
    public function authenticated_admin_can_view_cashboxes_index()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('cash-boxes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('cash-boxes.index');
        $response->assertViewHas('transactions');
        $response->assertViewHas('currentBalance');
    }

    /** @test */
    public function regular_user_cannot_access_cashboxes()
    {
        $this->actingAs($this->user);

        $response = $this->get(route('cash-boxes.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_can_view_cashboxes_with_session_selection()
    {
        $superAdmin = User::factory()->create([
            'company_id' => null,
            'role' => 'super_admin',
        ]);

        $this->actingAs($superAdmin);
        session(['selected_company_id' => $this->company->id]);

        $response = $this->get(route('cash-boxes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('cash-boxes.index');
    }

    /** @test */
    public function admin_can_add_entry_to_cashbox()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('cash-boxes.store'), [
            'company_id' => $this->company->id,
            'amount' => 1000.50,
            'description' => 'Entrada de teste',
        ]);

        $response->assertRedirect(route('cash-boxes.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cash_boxes', [
            'company_id' => $this->company->id,
            'transaction_type' => 'entrada',
            'amount' => 1000.50,
            'description' => 'Entrada de teste',
        ]);
    }

    /** @test */
    public function admin_can_add_exit_to_cashbox()
    {
        // Primeiro adicionar saldo
        CashBox::addEntry(
            companyId: $this->company->id,
            createdBy: $this->admin->id,
            amount: 5000,
            description: 'Saldo inicial',
            responsible: $this->admin->name
        );

        $this->actingAs($this->admin);

        $response = $this->post(route('cash-boxes.exit'), [
            'company_id' => $this->company->id,
            'amount' => 500,
            'description' => 'Saída de teste',
        ]);

        $response->assertRedirect(route('cash-boxes.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cash_boxes', [
            'company_id' => $this->company->id,
            'transaction_type' => 'saida',
            'amount' => 500,
        ]);
    }

    /** @test */
    public function cannot_add_exit_with_insufficient_balance()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('cash-boxes.exit'), [
            'company_id' => $this->company->id,
            'amount' => 1000,
            'description' => 'Saída maior que saldo',
        ]);

        $response->assertSessionHasErrors('amount');
    }

    /** @test */
    public function get_balance_api_returns_current_balance()
    {
        CashBox::addEntry(
            companyId: $this->company->id,
            createdBy: $this->admin->id,
            amount: 2500,
            description: 'Teste',
            responsible: $this->admin->name
        );

        $this->actingAs($this->admin);

        $response = $this->get(route('cash-boxes.balance'));

        $response->assertStatus(200);
        $response->assertJson(['balance' => 2500]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_cashboxes()
    {
        $response = $this->get(route('cash-boxes.index'));

        $response->assertRedirect(route('login'));
    }
}
