<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @deprecated v2.0 — Substituído por BalanceTransaction.
 *
 * Este Model foi descontinuado na Fase 3 da migração.
 * A tabela financial_transactions foi preservada para
 * consulta de dados históricos.
 *
 * NÃO uses este Model em código novo.
 * Para operações financeiras, usa:
 *   - Balance::credit() / Balance::debit()
 *   - CashBox::receive() / CashBox::withdraw()
 *   - FinancialService (agora V2 puro)
 *   - BalanceTransaction para histórico
 *
 * Remoção prevista: Fase 4 (após migração de dados históricos)
 */
class FinancialTransaction extends Model
{
    use HasFactory, BelongsToCompany, SoftDeletes;

    /**
     * Campos preenchÃ­veis.
     */
    protected $fillable = [
        'type',
        'source',
        'balance_id',
        'cash_box_id',
        'reference_type',
        'reference_id',
        'amount',
        'direction',
        'running_balance',
        'description',
        'voucher_path',
        'voucher_number',
        'payment_method',
        'category',
        'metadata',
        'created_by',
        'approved_by',
        'approved_at',
        'approval_status',
        'is_locked',
        'transaction_date',
    ];

    /**
     * Casts de tipos.
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'running_balance' => 'decimal:2',
        'metadata' => 'array',
        'approved_at' => 'datetime',
        'is_locked' => 'boolean',
        'transaction_date' => 'datetime',
    ];

    /**
     * Boot do modelo.
     */
    protected static function booted(): void
    {
        parent::booted();

        // Aviso em ambiente de desenvolvimento
        static::creating(function () {
            if (app()->isLocal()) {
                logger()->warning(
                    '[DEPRECATED] FinancialTransaction está a ser usado. ' .
                    'Usa BalanceTransaction (V2).',
                    ['trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 5)]
                );
            }
        });

        // Impedir ediÃ§Ã£o de transaÃ§Ãµes bloqueadas
        static::updating(function ($transaction) {
            if ($transaction->isDirty(['amount', 'direction', 'type', 'source']) && $transaction->is_locked) {
                throw new \Exception('TransaÃ§Ãµes bloqueadas nÃ£o podem ser alteradas.');
            }
        });

        // Impedir eliminaÃ§Ã£o de transaÃ§Ãµes
        static::deleting(function ($transaction) {
            if ($transaction->is_locked) {
                throw new \Exception('TransaÃ§Ãµes bloqueadas nÃ£o podem ser eliminadas.');
            }
        });

        // Auto-calcular o running balance ao criar
        static::creating(function ($transaction) {
            if ($transaction->source === 'BALANCE' && $transaction->balance_id) {
                $balance = Balance::find($transaction->balance_id);
                if ($balance) {
                    $transaction->running_balance = $transaction->direction === 'IN'
                        ? $balance->current_balance + $transaction->amount
                        : $balance->current_balance - $transaction->amount;
                }
            } elseif ($transaction->source === 'CASH_BOX' && $transaction->cash_box_id) {
                $cashBox = CashBox::find($transaction->cash_box_id);
                if ($cashBox) {
                    $transaction->running_balance = $transaction->direction === 'IN'
                        ? $cashBox->current_balance + $transaction->amount
                        : $cashBox->current_balance - $transaction->amount;
                }
            }
        });

        // Atualizar saldo apÃ³s criar transaÃ§Ã£o
        static::created(function ($transaction) {
            $transaction->updateRelatedBalance();
        });
    }

    /**
     * Relacionamento: Saldo bancÃ¡rio.
     */
    public function balance(): BelongsTo
    {
        return $this->belongsTo(Balance::class);
    }

    /**
     * Relacionamento: Caixa.
     */
    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    /**
     * Relacionamento: Utilizador que criou.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relacionamento: Utilizador que aprovou.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relacionamento polimÃ³rfica: Documento de referÃªncia.
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope: Filtrar por tipo.
     */
    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Filtrar por fonte (BALANCE ou CASH_BOX).
     */
    public function scopeSource($query, string $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope: Filtrar por direcÃ§Ã£o (IN ou OUT).
     */
    public function scopeDirection($query, string $direction)
    {
        return $query->where('direction', $direction);
    }

    /**
     * Scope: Filtrar por perÃ­odo.
     */
    public function scopePeriod($query, string $period)
    {
        return $query->where('transaction_date', 'like', $period . '%');
    }

    /**
     * Scope: Filtrar por data especÃ­fica.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    /**
     * Scope: Apenas transaÃ§Ãµes aprovadas.
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'APPROVED');
    }

    /**
     * Scope: Apenas transaÃ§Ãµes pendentes.
     */
    public function scopePending($query)
    {
        return $query->where('approval_status', 'PENDING');
    }

    /**
     * Scope: Ordenar por data da transacÃ§Ã£o.
     */
    public function scopeChronological($query)
    {
        return $query->orderBy('transaction_date', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Calcular totais por tipo.
     */
    public function scopeTotalByType($query, string $type, string $direction)
    {
        return $query
            ->where('type', $type)
            ->where('direction', $direction)
            ->sum('amount');
    }

    /**
     * Atualizar o saldo relacionado apÃ³s transacÃ§Ã£o.
     */
    public function updateRelatedBalance(): void
    {
        if ($this->source === 'BALANCE' && $this->balance_id) {
            $balance = Balance::find($this->balance_id);
            if ($balance) {
                if ($this->direction === 'IN') {
                    $balance->increment('total_deposits', $this->amount);
                } else {
                    $balance->increment('total_expenses', $this->amount);
                }
                // Recalcular saldo actual
                $balance->update(['current_balance' => $balance->calculateBalance()]);
            }
        } elseif ($this->source === 'CASH_BOX' && $this->cash_box_id) {
            $cashBox = CashBox::find($this->cash_box_id);
            if ($cashBox) {
                if ($this->direction === 'IN') {
                    $cashBox->increment('total_refills', $this->amount);
                } else {
                    $cashBox->increment('total_expenses', $this->amount);
                }
                // Recalcular saldo actual
                $cashBox->update(['current_balance' => $cashBox->calculateBalance()]);
            }
        }
    }

    /**
     * Bloquear transacÃ§Ã£o (tornar imutÃ¡vel).
     */
    public function lock(): void
    {
        $this->update(['is_locked' => true]);
    }

    /**
     * Aprovar transacÃ§Ã£o.
     */
    public function approve(): void
    {
        $this->update([
            'approval_status' => 'APPROVED',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Rejeitar transacÃ§Ã£o.
     */
    public function reject(string $reason = ''): void
    {
        $this->update([
            'approval_status' => 'REJECTED',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($reason) {
            $metadata = $this->metadata ?? [];
            $metadata['rejection_reason'] = $reason;
            $this->update(['metadata' => $metadata]);
        }
    }

    /**
     * Verificar se pode ser editada.
     */
    public function canBeEdited(): bool
    {
        return !$this->is_locked && $this->approval_status === 'PENDING';
    }

    /**
     * Accessor: Formatar valor para exibiÃ§Ã£o.
     */
    public function getFormattedAmountAttribute(): string
    {
        $sign = $this->direction === 'IN' ? '+' : '-';
        return $sign . number_format($this->amount, 2, ',', '.') . ' KZ';
    }

    /**
     * Accessor: Formatar saldo corrente para exibiÃ§Ã£o.
     */
    public function getFormattedRunningBalanceAttribute(): string
    {
        return number_format($this->running_balance, 2, ',', '.') . ' KZ';
    }

    /**
     * Accessor: Label do tipo de transacÃ§Ã£o.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'DEPOSIT' => 'DepÃ³sito',
            'REFILL' => 'ReforÃ§o de Caixa',
            'INVOICE_PAYMENT' => 'Pagamento de Fatura',
            'CASH_PURCHASE' => 'Compra Avulsa',
            'TRANSFER_OUT' => 'TransferÃªncia (SaÃ­da)',
            'TRANSFER_IN' => 'TransferÃªncia (Entrada)',
            'ADJUSTMENT' => 'Ajuste',
            'REVERSAL' => 'Estorno',
            default => $this->type,
        };
    }
}
