<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;

class BalanceTransaction extends Model
{
    use HasUuids, BelongsToCompany;

    protected $table = 'balance_transactions';

    protected $fillable = [
        'created_by',
        'source_type',
        'source_id',
        'type',              // credit | debit | transfer
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'reference',
        'invoice_id',
        // ── Campos V2 enriquecidos ────────────────────────────────
        'approval_status',   // APPROVED | PENDING | REJECTED
        'approved_by',
        'approved_at',
        'is_locked',
        'voucher_path',
        'voucher_number',
        'payment_method',
        'category',          // DEPOSIT | INVOICE_PAYMENT | CASH_PURCHASE | REFILL | REVERSAL
        'metadata',
        'reference_type',
        'reference_id',
        'transaction_date',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after'  => 'decimal:2',
        'is_locked'      => 'boolean',
        'metadata'       => 'array',
        'approved_at'    => 'datetime',
        'transaction_date' => 'date',
    ];

    // ── Constantes ────────────────────────────────────────────────────
    const APPROVAL_PENDING  = 'PENDING';
    const APPROVAL_APPROVED = 'APPROVED';
    const APPROVAL_REJECTED = 'REJECTED';

    const CATEGORY_DEPOSIT         = 'DEPOSIT';
    const CATEGORY_INVOICE_PAYMENT = 'INVOICE_PAYMENT';
    const CATEGORY_CASH_PURCHASE   = 'CASH_PURCHASE';
    const CATEGORY_REFILL          = 'REFILL';
    const CATEGORY_REVERSAL        = 'REVERSAL';
    const CATEGORY_ADJUSTMENT      = 'ADJUSTMENT';

    // ── Boot Events ───────────────────────────────────────────────────
    protected static function booted(): void
    {
        // Validação antes de criar
        static::creating(function (self $tx) {
            // Valida valor mínimo
            if ($tx->amount < 0.01) {
                throw new \InvalidArgumentException('Valor mínimo: 0.01');
            }

            // Valida tipo
            if (!in_array($tx->type, ['credit', 'debit', 'transfer'], true)) {
                throw new \InvalidArgumentException('Tipo inválido: ' . $tx->type);
            }

            // Valida categoria
            $validCategories = [
                self::CATEGORY_DEPOSIT,
                self::CATEGORY_INVOICE_PAYMENT,
                self::CATEGORY_CASH_PURCHASE,
                self::CATEGORY_REFILL,
                self::CATEGORY_REVERSAL,
                self::CATEGORY_ADJUSTMENT,
            ];
            if ($tx->category && !in_array($tx->category, $validCategories, true)) {
                throw new \InvalidArgumentException('Categoria inválida: ' . $tx->category);
            }

            // Valida consistência de saldo
            if ($tx->type === 'credit') {
                $expected = $tx->balance_before + $tx->amount;
            } else {
                $expected = $tx->balance_before - $tx->amount;
            }

            if (abs($expected - $tx->balance_after) > 0.01) {
                throw new \RuntimeException(
                    sprintf(
                        'Inconsistência de saldo. Esperado: %.2f, Registrado: %.2f',
                        $expected,
                        $tx->balance_after
                    )
                );
            }
        });

        // Impede edição ou eliminação de transações bloqueadas
        static::updating(function (self $tx) {
            if ($tx->getOriginal('is_locked')) {
                throw new \RuntimeException(
                    "Transação #{$tx->id} está bloqueada e não pode ser alterada."
                );
            }

            // Impede alteração de campos críticos
            $protectedFields = ['amount', 'type', 'source_type', 'source_id', 'balance_before', 'balance_after'];
            foreach ($protectedFields as $field) {
                if ($tx->isDirty($field)) {
                    throw new \RuntimeException(
                        "Campo '{$field}' não pode ser alterado após criação."
                    );
                }
            }
        });

        static::deleting(function (self $tx) {
            if ($tx->is_locked) {
                throw new \RuntimeException(
                    "Transação #{$tx->id} está bloqueada e não pode ser eliminada."
                );
            }

            // Impede eliminação de transações aprovadas
            if ($tx->approval_status === self::APPROVAL_APPROVED) {
                throw new \RuntimeException(
                    "Transações aprovadas não podem ser eliminadas. Use estorno."
                );
            }
        });
    }

    // ── Relacionamentos ───────────────────────────────────────────────
    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function referenceable(): MorphTo
    {
        return $this->morphTo('reference');
    }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopePending(Builder $q): Builder
    {
        return $q->where('approval_status', self::APPROVAL_PENDING);
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('approval_status', self::APPROVAL_APPROVED);
    }

    public function scopeByCategory(Builder $q, string $category): Builder
    {
        return $q->where('category', $category);
    }

    public function scopeByPeriod(Builder $q, string $from, string $to): Builder
    {
        return $q->whereBetween('transaction_date', [$from, $to]);
    }

    // ── Métodos de Negócio ────────────────────────────────────────────

    /**
     * Aprova a transação (apenas se PENDING).
     */
    public function approve(): void
    {
        if ($this->approval_status !== self::APPROVAL_PENDING) {
            throw new \RuntimeException('Apenas transações PENDING podem ser aprovadas.');
        }
        $this->update([
            'approval_status' => self::APPROVAL_APPROVED,
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
        ]);
    }

    /**
     * Rejeita a transação e estorna o saldo na fonte.
     */
    public function reject(string $reason): void
    {
        if ($this->approval_status !== self::APPROVAL_PENDING) {
            throw new \RuntimeException('Apenas transações PENDING podem ser rejeitadas.');
        }
        \DB::transaction(function () use ($reason) {
            // Estorna o saldo na fonte
            $source = $this->source;
            $field  = 'current_balance';
            if ($this->type === 'credit') {
                $source->decrement($field, $this->amount);
            } else {
                $source->increment($field, $this->amount);
            }

            $this->update([
                'approval_status' => self::APPROVAL_REJECTED,
                'metadata'        => array_merge(
                    $this->metadata ?? [],
                    ['rejection_reason' => $reason, 'rejected_at' => now()->toIso8601String()]
                ),
            ]);
        });
    }

    /**
     * Bloqueia a transação (imutável para auditoria).
     */
    public function lock(): void
    {
        $this->update(['is_locked' => true]);
    }

    /**
     * Verifica se pode ser editada.
     */
    public function canBeEdited(): bool
    {
        return !$this->is_locked
            && $this->approval_status !== self::APPROVAL_REJECTED;
    }

    // ── Helpers de Apresentação ───────────────────────────────────────
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'credit'   => 'Entrada',
            'debit'    => 'Saída',
            'transfer' => 'Transferência',
            default    => ucfirst($this->type),
        };
    }

    public function getApprovalLabel(): string
    {
        return match($this->approval_status) {
            self::APPROVAL_APPROVED => 'Aprovado',
            self::APPROVAL_PENDING  => 'Pendente',
            self::APPROVAL_REJECTED => 'Rejeitado',
            default                 => $this->approval_status,
        };
    }

    public function getCategoryLabel(): string
    {
        return match($this->category) {
            self::CATEGORY_DEPOSIT         => 'Depósito',
            self::CATEGORY_INVOICE_PAYMENT => 'Pagamento de Fatura',
            self::CATEGORY_CASH_PURCHASE   => 'Compra a Dinheiro',
            self::CATEGORY_REFILL          => 'Reforço de Caixa',
            self::CATEGORY_REVERSAL        => 'Estorno',
            self::CATEGORY_ADJUSTMENT      => 'Ajuste',
            default                        => $this->category ?? '—',
        };
    }
}
