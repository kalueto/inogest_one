<?php

namespace Tests\Unit;

use App\Models\Balance;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceTest extends TestCase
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
        ]);
    }

    /** @test */
    public function it_can_recalculate_final_balance()
    {
        $balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 500,
            'total_purchases' => 300,
            'final_balance' => 0, // Will be recalculated
        ]);

        $balance->recalculateFinal();

        $this->assertEquals(1200, $balance->final_balance);
        // 1000 (initial) + 500 (transferred) - 300 (purchases) = 1200
    }

    /** @test */
    public function it_can_add_purchase_and_recalculate()
    {
        $balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 1000,
        ]);

        $balance->addPurchase(250);

        $this->assertEquals(250, $balance->total_purchases);
        $this->assertEquals(750, $balance->final_balance);
        // 1000 (initial) + 0 (transferred) - 250 (purchases) = 750
    }

    /** @test */
    public function it_can_add_transfer_and_recalculate()
    {
        $balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 1000,
        ]);

        $balance->addTransfer(500);

        $this->assertEquals(500, $balance->transferred_amount);
        $this->assertEquals(1500, $balance->final_balance);
        // 1000 (initial) + 500 (transferred) - 0 (purchases) = 1500
    }

    /** @test */
    public function it_can_check_positive_balance()
    {
        $balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 1000,
        ]);

        $this->assertTrue($balance->hasPositiveBalance());
        $this->assertFalse($balance->hasNegativeBalance());
    }

    /** @test */
    public function it_can_check_negative_balance()
    {
        $balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->toDateString(),
            'initial_balance' => 100,
            'transferred_amount' => 0,
            'total_purchases' => 200,
            'final_balance' => -100,
        ]);

        $this->assertTrue($balance->hasNegativeBalance());
        $this->assertFalse($balance->hasPositiveBalance());
    }

    /** @test */
    public function it_computes_final_balance_correctly()
    {
        $result = Balance::computeFinalBalance(1000, 500, 300);
        $this->assertEquals(1200, $result);

        $result = Balance::computeFinalBalance(1000, 0, 1500);
        $this->assertEquals(-500, $result);
    }

    /** @test */
    public function it_can_get_latest_final_balance()
    {
        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->subDays(2)->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 0,
            'total_purchases' => 0,
            'final_balance' => 1000,
        ]);

        Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'date' => now()->subDay()->toDateString(),
            'initial_balance' => 1000,
            'transferred_amount' => 500,
            'total_purchases' => 300,
            'final_balance' => 1200,
        ]);

        $latest = Balance::getLatestFinalBalance($this->company->id);
        $this->assertEquals(1200, $latest);
    }
}
