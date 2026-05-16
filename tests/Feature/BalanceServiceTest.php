<?php

namespace Tests\Feature;

use App\Models\Balance;
use App\Models\Company;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BalanceService $service;
    protected Company $company;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new BalanceService();
        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
        ]);

        $this->actingAs($this->user);
    }

    /** @test */
    public function it_can_create_balance_for_date()
    {
        $date = now()->toDateString();
        
        $balance = $this->service->getOrCreateForDate(
            $this->company->id,
            $date,
            1000
        );

        $this->assertInstanceOf(Balance::class, $balance);
        $this->assertEquals($this->company->id, $balance->company_id);
        $this->assertEquals($date, $balance->date->toDateString());
        $this->assertEquals(1000, $balance->initial_balance);
    }

    /** @test */
    public function it_returns_existing_balance_if_already_exists()
    {
        $date = now()->toDateString();
        
        $balance1 = $this->service->getOrCreateForDate(
            $this->company->id,
            $date,
            1000
        );

        $balance2 = $this->service->getOrCreateForDate(
            $this->company->id,
            $date,
            2000 // Different initial balance
        );

        $this->assertEquals($balance1->id, $balance2->id);
        $this->assertEquals(1000, $balance2->initial_balance); // Original value preserved
    }

    /** @test */
    public function it_can_register_transfer()
    {
        $date = now()->toDateString();
        
        $balance = $this->service->registerTransfer(
            $this->company->id,
            $date,
            500,
            'VOUCHER-123',
            'John Doe'
        );

        $this->assertEquals(500, $balance->transferred_amount);
        $this->assertEquals('VOUCHER-123', $balance->voucher_number);
        $this->assertEquals('John Doe', $balance->approved_by);
    }

    /** @test */
    public function it_can_register_purchase()
    {
        $date = now()->toDateString();
        
        // Create initial balance
        $this->service->getOrCreateForDate($this->company->id, $date, 1000);

        // Register purchase
        $balance = $this->service->registerPurchase(
            $this->company->id,
            $date,
            250,
            'INV-001'
        );

        $this->assertEquals(250, $balance->total_purchases);
        $this->assertEquals(750, $balance->final_balance);
        // 1000 (initial) + 0 (transferred) - 250 (purchases) = 750
    }

    /** @test */
    public function it_can_get_period_summary()
    {
        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Create multiple balances
        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->subDays(5)->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 500,
            'total_purchases' => 300,
            'final_balance' => 1200,
        ]);

        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->subDays(3)->toDateString(),
            'initial_balance' => 1200,
            'transferred_amount' => 0,
            'total_purchases' => 400,
            'final_balance' => 800,
        ]);

        $summary = $this->service->getPeriodSummary(
            $this->company->id,
            $startDate,
            $endDate
        );

        $this->assertEquals(2200, $summary['total_initial']);
        $this->assertEquals(500, $summary['total_transferred']);
        $this->assertEquals(700, $summary['total_purchases']);
        $this->assertEquals(2000, $summary['total_final']);
        $this->assertEquals(2, $summary['count']);
    }

    /** @test */
    public function it_uses_previous_day_balance_as_initial_if_not_provided()
    {
        // Create balance for yesterday
        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->subDay()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 500,
            'total_purchases' => 300,
            'final_balance' => 1200,
        ]);

        // Create balance for today without initial_balance
        $balance = $this->service->getOrCreateForDate(
            $this->company->id,
            now()->toDateString()
        );

        $this->assertEquals(1200, $balance->initial_balance);
    }
}
