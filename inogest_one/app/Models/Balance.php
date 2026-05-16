<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class Balance extends Model
{
    use HasUuids, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'created_by',
        'date',
        'initial_balance',
        'transferred_amount',
        'total_purchases',
        'final_balance',
        'voucher_number',
        'voucher_file',
        'approved_by',
        'description',
    ];

    protected $casts = [
        'date'               => 'date',
        'initial_balance'    => 'decimal:2',
        'transferred_amount' => 'decimal:2',
        'total_purchases'    => 'decimal:2',
        'final_balance'      => 'decimal:2',
    ];

    // --- Relacionamentos ---

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // --- Scopes ---

    public function scopeByPeriod($query, ?string $from, ?string $to)
    {
        return $query
            ->when($from, fn($q) => $q->whereDate('date', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('date', '<=', $to));
    }

    // --- Métodos Estáticos ---

    public static function calculatePurchasesForDate(?string $companyId, string $date): float
    {
        if (!$companyId) return 0.0;

        return Invoice::where('company_id', $companyId)
            ->whereIn('status', ['DRAFT', 'FINALIZED'])
            ->whereDate('purchase_date', $date)
            ->sum('total_amount') ?? 0;
    }

    public static function getLatestFinalBalance(?string $companyId): float
    {
        if (!$companyId) return 0.0;

        return self::where('company_id', $companyId)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->value('final_balance') ?? 0;
    }

    public static function computeFinalBalance(float $initial, float $transferred, float $purchases): float
    {
        return $initial + $transferred - $purchases;
    }

    // --- Métodos de Instância ---

    /**
     * Recalcular o saldo final baseado nos valores atuais
     * 
     * @return self
     */
    public function recalculateFinal(): self
    {
        $this->final_balance = $this->computeFinalBalance(
            (float) $this->initial_balance,
            (float) $this->transferred_amount,
            (float) $this->total_purchases
        );

        return $this;
    }

    /**
     * Adicionar valor de compra ao total e recalcular saldo final
     * 
     * @param float $amount
     * @return self
     */
    public function addPurchase(float $amount): self
    {
        $this->total_purchases += $amount;
        $this->recalculateFinal();
        $this->save();

        return $this;
    }

    /**
     * Adicionar transferência e recalcular saldo final
     * 
     * @param float $amount
     * @return self
     */
    public function addTransfer(float $amount): self
    {
        $this->transferred_amount += $amount;
        $this->recalculateFinal();
        $this->save();

        return $this;
    }

    /**
     * Verificar se o saldo é positivo
     * 
     * @return bool
     */
    public function hasPositiveBalance(): bool
    {
        return $this->final_balance > 0;
    }

    /**
     * Verificar se o saldo é negativo
     * 
     * @return bool
     */
    public function hasNegativeBalance(): bool
    {
        return $this->final_balance < 0;
    }
}
