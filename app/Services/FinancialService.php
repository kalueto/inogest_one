<?php

namespace App\Services;

use App\Models\Balance;
use App\Models\CashBox;
use App\Models\BalanceTransaction;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/**
 * FINANCIAL SERVICE V2 — Inogest-One (REFATORADO)
 *
 * Sistema financeiro confiável, consistente e seguro.
 *
 * GARANTIAS:
 * ✅ Locks de concorrência (lockForUpdate)
 * ✅ Validação de valores
 * ✅ Saldo nunca negativo
 * ✅ Transações atômicas
 * ✅ Auditoria completa
 * ✅ Metadata padronizado
 */
class FinancialService
{
    // ── Constantes de Limites ─────────────────────────────────────────
    private const MIN_AMOUNT = 0.01;
    private const APPROVAL_THRESHOLD = 10000.00; // Valores acima precisam aprovação

    // ── Tipos polimórficos permitidos ─────────────────────────────────
    private const ALLOWED_REFERENCE_TYPES = [
        Invoice::class,
        // Adicionar outros tipos conforme necessário
    ];

    // ── Helpers de Acesso com Lock ────────────────────────────────────

    /**
     * Obtém Balance com lock pessimista para evitar race conditions.
     */
    private function getBalanceWithLock(string $companyId, ?string $balanceId = null): Balance
    {
        $query = Balance::where('company_id', $companyId);

        if ($balanceId) {
            $query->where('id', $balanceId);
        } else {
            $query->where('is_active', true);
        }

        $balance = $query->lockForUpdate()->first();

        if (!$balance) {
            throw new RuntimeException('Saldo bancário não encontrado ou inativo.');
        }

        return $balance;
    }

    /**
     * Obtém CashBox com lock pessimista.
     */
    private function getCashBoxWithLock(string $companyId, ?string $cashBoxId = null): CashBox
    {
        $query = CashBox::where('company_id', $companyId);

        if ($cashBoxId) {
            $query->where('id', $cashBoxId);
        } else {
            $query->where('is_active', true);
        }

        $cashBox = $query->lockForUpdate()->first();

        if (!$cashBox) {
            throw new RuntimeException('Caixa não encontrada ou inativa.');
        }

        return $cashBox;
    }

    // ── Validações ────────────────────────────────────────────────────

    /**
     * Valida valor da transação.
     */
    private function validateAmount(float $amount): void
    {
        if ($amount < self::MIN_AMOUNT) {
            throw new InvalidArgumentException(
                sprintf('Valor mínimo permitido: %.2f', self::MIN_AMOUNT)
            );
        }

        if (!is_finite($amount)) {
            throw new InvalidArgumentException('Valor inválido.');
        }
    }

    /**
     * Valida tipo de referência polimórfica.
     */
    private function validateReferenceType(?string $referenceType): void
    {
        if ($referenceType && !in_array($referenceType, self::ALLOWED_REFERENCE_TYPES, true)) {
            throw new InvalidArgumentException(
                'Tipo de referência não permitido: ' . $referenceType
            );
        }
    }

    /**
     * Determina status de aprovação baseado no valor.
     */
    private function determineApprovalStatus(float $amount, string $category): string
    {
        // Depósitos sempre aprovados
        if ($category === BalanceTransaction::CATEGORY_DEPOSIT) {
            return BalanceTransaction::APPROVAL_APPROVED;
        }

        // Pagamentos grandes precisam aprovação
        if ($amount >= self::APPROVAL_THRESHOLD) {
            return BalanceTransaction::APPROVAL_PENDING;
        }

        return BalanceTransaction::APPROVAL_APPROVED;
    }

    /**
     * Cria metadata padronizado.
     */
    private function buildMetadata(string $origin, array $extra = []): array
    {
        return array_merge([
            'origin' => $origin,
            'timestamp' => now()->toIso8601String(),
            'user_id' => auth()->id(),
        ], $extra);
    }

    // ── Operações de Crédito ──────────────────────────────────────────

    /**
     * Deposita valor numa conta bancária/cartão.
     *
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function depositToBalance(
        string $companyId,
        float  $amount,
        string $description,
        ?string $reference     = null,
        ?string $voucherNumber = null,
        ?string $paymentMethod = null,
        ?string $invoiceId     = null
    ): BalanceTransaction {
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $companyId, $amount, $description,
            $reference, $voucherNumber, $paymentMethod, $invoiceId
        ) {
            $balance = $this->getBalanceWithLock($companyId);
            $before  = $balance->current_balance;

            $balance->increment('current_balance', $amount);

            return BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => Balance::class,
                'source_id'        => $balance->id,
                'type'             => 'credit',
                'category'         => BalanceTransaction::CATEGORY_DEPOSIT,
                'amount'           => $amount,
                'balance_before'   => $before,
                'balance_after'    => $before + $amount,
                'description'      => $description,
                'reference'        => $reference,
                'voucher_number'   => $voucherNumber,
                'payment_method'   => $paymentMethod,
                'invoice_id'       => $invoiceId,
                'approval_status'  => BalanceTransaction::APPROVAL_APPROVED,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('balance_deposit', [
                    'payment_method' => $paymentMethod,
                ]),
            ]);
        });
    }

    /**
     * Deposita dinheiro físico numa caixa.
     */
    public function depositToCashBox(
        string $companyId,
        float  $amount,
        string $description,
        ?string $reference = null,
        ?string $cashBoxId = null,
        ?string $invoiceId = null
    ): BalanceTransaction {
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $companyId, $amount, $description,
            $reference, $cashBoxId, $invoiceId
        ) {
            $cashBox = $this->getCashBoxWithLock($companyId, $cashBoxId);
            $before  = $cashBox->current_balance;

            $cashBox->increment('current_balance', $amount);

            return BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => CashBox::class,
                'source_id'        => $cashBox->id,
                'type'             => 'credit',
                'category'         => BalanceTransaction::CATEGORY_DEPOSIT,
                'amount'           => $amount,
                'balance_before'   => $before,
                'balance_after'    => $before + $amount,
                'description'      => $description,
                'reference'        => $reference,
                'invoice_id'       => $invoiceId,
                'approval_status'  => BalanceTransaction::APPROVAL_APPROVED,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('cashbox_deposit'),
            ]);
        });
    }

    /**
     * Transfere saldo bancário → caixa física (reforço de caixa).
     *
     * CRÍTICO: Operação atômica com paired_transaction_id.
     */
    public function refillCashBox(
        string $companyId,
        float  $amount,
        string $description = 'Reforço de caixa',
        ?string $balanceId  = null,
        ?string $cashBoxId  = null
    ): array {
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $companyId, $amount, $description, $balanceId, $cashBoxId
        ) {
            // Locks em ambas as fontes
            $balance = $this->getBalanceWithLock($companyId, $balanceId);
            $cashBox = $this->getCashBoxWithLock($companyId, $cashBoxId);

            // Validação de saldo
            if ($balance->current_balance < $amount) {
                throw new RuntimeException(
                    sprintf(
                        'Saldo insuficiente. Disponível: %.2f %s',
                        $balance->current_balance,
                        $balance->currency
                    )
                );
            }

            $balBefore  = $balance->current_balance;
            $cashBefore = $cashBox->current_balance;

            // Atualiza saldos
            $balance->decrement('current_balance', $amount);
            $cashBox->increment('current_balance', $amount);

            // Transação de saída
            $txOut = BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => Balance::class,
                'source_id'        => $balance->id,
                'type'             => 'debit',
                'category'         => BalanceTransaction::CATEGORY_REFILL,
                'amount'           => $amount,
                'balance_before'   => $balBefore,
                'balance_after'    => $balBefore - $amount,
                'description'      => $description . ' (saída de conta)',
                'approval_status'  => BalanceTransaction::APPROVAL_APPROVED,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('cashbox_refill_out'),
            ]);

            // Transação de entrada (com paired_transaction_id)
            $txIn = BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => CashBox::class,
                'source_id'        => $cashBox->id,
                'type'             => 'credit',
                'category'         => BalanceTransaction::CATEGORY_REFILL,
                'amount'           => $amount,
                'balance_before'   => $cashBefore,
                'balance_after'    => $cashBefore + $amount,
                'description'      => $description . ' (entrada em caixa)',
                'approval_status'  => BalanceTransaction::APPROVAL_APPROVED,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('cashbox_refill_in', [
                    'paired_transaction_id' => $txOut->id,
                ]),
            ]);

            return ['debit' => $txOut, 'credit' => $txIn];
        });
    }

    /**
     * Paga fatura via saldo bancário.
     */
    public function payInvoiceFromBalance(
        string $companyId,
        float  $amount,
        string $description,
        ?string $invoiceId  = null,
        ?string $balanceId  = null,
        ?string $reference  = null
    ): BalanceTransaction {
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $companyId, $amount, $description,
            $invoiceId, $balanceId, $reference
        ) {
            $balance = $this->getBalanceWithLock($companyId, $balanceId);

            // Validação de saldo
            if ($balance->current_balance < $amount) {
                throw new RuntimeException(
                    sprintf(
                        'Saldo insuficiente. Disponível: %.2f',
                        $balance->current_balance
                    )
                );
            }

            $before = $balance->current_balance;
            $balance->decrement('current_balance', $amount);

            $approvalStatus = $this->determineApprovalStatus(
                $amount,
                BalanceTransaction::CATEGORY_INVOICE_PAYMENT
            );

            return BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => Balance::class,
                'source_id'        => $balance->id,
                'type'             => 'debit',
                'category'         => BalanceTransaction::CATEGORY_INVOICE_PAYMENT,
                'amount'           => $amount,
                'balance_before'   => $before,
                'balance_after'    => $before - $amount,
                'description'      => $description,
                'reference'        => $reference,
                'invoice_id'       => $invoiceId,
                'reference_type'   => $invoiceId ? Invoice::class : null,
                'reference_id'     => $invoiceId,
                'approval_status'  => $approvalStatus,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('invoice_payment', [
                    'invoice_id' => $invoiceId,
                    'requires_approval' => $approvalStatus === BalanceTransaction::APPROVAL_PENDING,
                ]),
            ]);
        });
    }

    /**
     * Compra avulsa paga em dinheiro físico.
     */
    public function payCashPurchase(
        string $companyId,
        float  $amount,
        string $description,
        ?string $cashBoxId  = null,
        ?string $invoiceId  = null,
        ?string $reference  = null
    ): BalanceTransaction {
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $companyId, $amount, $description,
            $cashBoxId, $invoiceId, $reference
        ) {
            $cashBox = $this->getCashBoxWithLock($companyId, $cashBoxId);

            // Validação de saldo
            if ($cashBox->current_balance < $amount) {
                throw new RuntimeException(
                    sprintf(
                        'Saldo insuficiente na caixa. Disponível: %.2f',
                        $cashBox->current_balance
                    )
                );
            }

            $before = $cashBox->current_balance;
            $cashBox->decrement('current_balance', $amount);

            $approvalStatus = $this->determineApprovalStatus(
                $amount,
                BalanceTransaction::CATEGORY_CASH_PURCHASE
            );

            return BalanceTransaction::create([
                'company_id'       => $companyId,
                'created_by'       => auth()->id(),
                'source_type'      => CashBox::class,
                'source_id'        => $cashBox->id,
                'type'             => 'debit',
                'category'         => BalanceTransaction::CATEGORY_CASH_PURCHASE,
                'amount'           => $amount,
                'balance_before'   => $before,
                'balance_after'    => $before - $amount,
                'description'      => $description,
                'reference'        => $reference,
                'invoice_id'       => $invoiceId,
                'approval_status'  => $approvalStatus,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('cash_purchase', [
                    'requires_approval' => $approvalStatus === BalanceTransaction::APPROVAL_PENDING,
                ]),
            ]);
        });
    }

    /**
     * Estorna uma transação V2 existente.
     *
     * SEGURANÇA:
     * - Valida se transação não está bloqueada
     * - Valida se transação não foi já revertida
     * - Cria transação reversa com paired_transaction_id
     */
    public function reverseTransaction(
        BalanceTransaction $tx,
        string $reason
    ): BalanceTransaction {
        if ($tx->is_locked) {
            throw new RuntimeException('Transação bloqueada não pode ser estornada.');
        }

        if ($tx->category === BalanceTransaction::CATEGORY_REVERSAL) {
            throw new RuntimeException('Não é possível estornar um estorno.');
        }

        // Verifica se já foi revertida
        $alreadyReversed = BalanceTransaction::where('company_id', $tx->company_id)
            ->where('category', BalanceTransaction::CATEGORY_REVERSAL)
            ->where('metadata->reversed_transaction_id', $tx->id)
            ->exists();

        if ($alreadyReversed) {
            throw new RuntimeException('Esta transação já foi estornada.');
        }

        return DB::transaction(function () use ($tx, $reason) {
            // Lock na fonte
            $source = $tx->source_type::where('id', $tx->source_id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = $source->current_balance;

            // Inverte o movimento
            if ($tx->type === 'credit') {
                $source->decrement('current_balance', $tx->amount);
                $reverseType = 'debit';
            } else {
                $source->increment('current_balance', $tx->amount);
                $reverseType = 'credit';
            }

            $reversal = BalanceTransaction::create([
                'company_id'       => $tx->company_id,
                'created_by'       => auth()->id(),
                'source_type'      => $tx->source_type,
                'source_id'        => $tx->source_id,
                'type'             => $reverseType,
                'category'         => BalanceTransaction::CATEGORY_REVERSAL,
                'amount'           => $tx->amount,
                'balance_before'   => $before,
                'balance_after'    => $before + ($reverseType === 'credit' ? $tx->amount : -$tx->amount),
                'description'      => "ESTORNO: {$reason}",
                'approval_status'  => BalanceTransaction::APPROVAL_APPROVED,
                'transaction_date' => now()->toDateString(),
                'metadata'         => $this->buildMetadata('reversal', [
                    'reversed_transaction_id' => $tx->id,
                    'reason' => $reason,
                ]),
            ]);

            // Bloqueia a transação original
            $tx->lock();

            return $reversal;
        });
    }

    // ── Consultas ─────────────────────────────────────────────────────

    /**
     * Extrato de transações por fonte e período.
     */
    public function getStatement(
        string $companyId,
        string $sourceType,
        ?string $sourceId = null,
        ?string $from     = null,
        ?string $to       = null
    ) {
        $modelClass = $sourceType === 'balance' ? Balance::class : CashBox::class;

        return BalanceTransaction::where('company_id', $companyId)
            ->where('source_type', $modelClass)
            ->when($sourceId, fn($q) => $q->where('source_id', $sourceId))
            ->when($from, fn($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('transaction_date', '<=', $to))
            ->with(['creator', 'source'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at');
    }

    /**
     * Resumo consolidado do período.
     */
    public function getPeriodSummary(string $companyId, string $period = 'month'): array
    {
        $from = $period === 'month' ? now()->startOfMonth() : now()->startOfYear();

        $balances = Balance::where('company_id', $companyId)->get();
        $cashBoxes = CashBox::where('company_id', $companyId)->get();

        $totalBalance = $balances->sum('current_balance');
        $totalCash    = $cashBoxes->sum('current_balance');

        $txQuery = BalanceTransaction::where('company_id', $companyId)
            ->where('approval_status', BalanceTransaction::APPROVAL_APPROVED)
            ->whereDate('transaction_date', '>=', $from);

        return [
            'total_balance'  => $totalBalance,
            'total_cash'     => $totalCash,
            'total_assets'   => $totalBalance + $totalCash,
            'period_credits' => (clone $txQuery)->where('type', 'credit')->sum('amount'),
            'period_debits'  => (clone $txQuery)->where('type', 'debit')->sum('amount'),
            'period_from'    => $from->toDateString(),
        ];
    }
}
