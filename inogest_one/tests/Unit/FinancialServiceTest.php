<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\FinancialService;
use App\Models\Balance;
use App\Models\CashBox;
use App\Models\BalanceTransaction;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class FinancialServiceTest extends TestCase
{
    use RefreshDatabase;

    private FinancialService $service;
    private Company $company;
    private User $user;
    private Balance $balance;
    private CashBox $cashBox;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new FinancialService();

        // Criar empresa e usuário
        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);

        $this->actingAs($this->user);

        // Criar Balance e CashBox
        $this->balance = Balance::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'name' => 'Conta Principal',
            'type' => 'bank_account',
            'current_balance' => 10000.00,
            'currency' => 'AOA',
            'is_active' => true,
        ]);

        $this->cashBox = CashBox::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'name' => 'Caixa Principal',
            'current_balance' => 5000.00,
            'opening_balance' => 5000.00,
            'currency' => 'AOA',
            'is_active' => true,
        ]);
    }

    /** @test */
    public function it_deposits_to_balance_correctly()
    {
        $tx = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito teste'
        );

        $this->assertInstanceOf(BalanceTransaction::class, $tx);
        $this->assertEquals('credit', $tx->type);
        $this->assertEquals(1000.00, $tx->amount);
        $this->assertEquals(BalanceTransaction::APPROVAL_APPROVED, $tx->approval_status);

        // Verifica saldo atualizado
        $this->balance->refresh();
        $this->assertEquals(11000.00, $this->balance->current_balance);
    }

    /** @test */
    public function it_validates_minimum_amount()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Valor mínimo permitido');

        $this->service->depositToBalance(
            $this->company->id,
            0.001,
            'Valor inválido'
        );
    }

    /** @test */
    public function it_prevents_negative_balance()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Saldo insuficiente');

        $this->service->payInvoiceFromBalance(
            $this->company->id,
            15000.00, // Mais que o saldo disponível
            'Pagamento impossível'
        );
    }

    /** @test */
    public function it_refills_cashbox_atomically()
    {
        $result = $this->service->refillCashBox(
            $this->company->id,
            2000.00,
            'Reforço de caixa'
        );

        $this->assertArrayHasKey('debit', $result);
        $this->assertArrayHasKey('credit', $result);

        // Verifica saldos
        $this->balance->refresh();
        $this->cashBox->refresh();

        $this->assertEquals(8000.00, $this->balance->current_balance);
        $this->assertEquals(7000.00, $this->cashBox->current_balance);

        // Verifica paired_transaction_id
        $txIn = $result['credit'];
        $this->assertArrayHasKey('paired_transaction_id', $txIn->metadata);
        $this->assertEquals($result['debit']->id, $txIn->metadata['paired_transaction_id']);
    }

    /** @test */
    public function it_requires_approval_for_large_payments()
    {
        $tx = $this->service->payInvoiceFromBalance(
            $this->company->id,
            15000.00, // Acima do threshold (10000)
            'Pagamento grande'
        );

        $this->assertEquals(BalanceTransaction::APPROVAL_PENDING, $tx->approval_status);
    }

    /** @test */
    public function it_reverses_transaction_correctly()
    {
        // Criar transação original
        $original = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito a ser estornado'
        );

        $this->balance->refresh();
        $balanceAfterDeposit = $this->balance->current_balance;

        // Estornar
        $reversal = $this->service->reverseTransaction($original, 'Erro no depósito');

        $this->assertEquals(BalanceTransaction::CATEGORY_REVERSAL, $reversal->category);
        $this->assertEquals('debit', $reversal->type);
        $this->assertEquals($original->amount, $reversal->amount);

        // Verifica saldo voltou ao original
        $this->balance->refresh();
        $this->assertEquals($balanceAfterDeposit - 1000.00, $this->balance->current_balance);

        // Verifica transação original foi bloqueada
        $original->refresh();
        $this->assertTrue($original->is_locked);
    }

    /** @test */
    public function it_prevents_double_reversal()
    {
        $original = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito'
        );

        // Primeiro estorno
        $this->service->reverseTransaction($original, 'Motivo 1');

        // Segundo estorno deve falhar
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('já foi estornada');

        $this->service->reverseTransaction($original, 'Motivo 2');
    }

    /** @test */
    public function it_prevents_reversal_of_locked_transaction()
    {
        $tx = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito'
        );

        $tx->lock();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('bloqueada não pode ser estornada');

        $this->service->reverseTransaction($tx, 'Tentativa inválida');
    }

    /** @test */
    public function it_handles_concurrent_transactions_safely()
    {
        // Simula concorrência com transações paralelas
        $results = [];

        DB::transaction(function () use (&$results) {
            $results[] = $this->service->depositToBalance(
                $this->company->id,
                100.00,
                'Depósito 1'
            );
        });

        DB::transaction(function () use (&$results) {
            $results[] = $this->service->depositToBalance(
                $this->company->id,
                200.00,
                'Depósito 2'
            );
        });

        $this->balance->refresh();
        $this->assertEquals(10300.00, $this->balance->current_balance);
    }

    /** @test */
    public function it_validates_balance_consistency()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Inconsistência de saldo');

        // Tentar criar transação com saldo inconsistente
        BalanceTransaction::create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'source_type' => Balance::class,
            'source_id' => $this->balance->id,
            'type' => 'credit',
            'category' => BalanceTransaction::CATEGORY_DEPOSIT,
            'amount' => 1000.00,
            'balance_before' => 10000.00,
            'balance_after' => 12000.00, // Inconsistente (deveria ser 11000)
            'description' => 'Teste inconsistência',
            'approval_status' => BalanceTransaction::APPROVAL_APPROVED,
            'transaction_date' => now()->toDateString(),
        ]);
    }

    /** @test */
    public function it_prevents_editing_approved_transactions()
    {
        $tx = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito'
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('não pode ser alterado após criação');

        $tx->amount = 2000.00;
        $tx->save();
    }

    /** @test */
    public function it_prevents_deleting_approved_transactions()
    {
        $tx = $this->service->depositToBalance(
            $this->company->id,
            1000.00,
            'Depósito'
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Transações aprovadas não podem ser eliminadas');

        $tx->delete();
    }
}
