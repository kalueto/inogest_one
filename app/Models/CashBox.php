<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;
use Illuminate\Support\Facades\Auth;

class CashBox extends Model
{
    use HasUuids, SoftDeletes, BelongsToCompany;

    protected $table = 'cash_boxes';

    protected $fillable = [
        'company_id',
        'name',
        'area',
        'balance',
        'total_received',
        'total_spent',
        'is_active',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_received' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    const TYPE_REFORCO = 'reforco';
    const TYPE_COMPRA  = 'compra';

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function transactions()
    {
        return $this->hasMany(CashBoxTransaction::class);
    }

    public function informalPurchases()
    {
        return $this->hasManyThrough(InformalPurchase::class, CashBoxTransaction::class);
    }

    public function addFunds(float $amount, string $description, ?string $observation = null): CashBoxTransaction
    {
        $oldBalance = $this->balance;
        $newBalance = $oldBalance + $amount;

        $transaction = $this->transactions()->create([
            'company_id' => $this->company_id,
            'type' => self::TYPE_REFORCO,
            'amount' => $amount,
            'balance_before' => $oldBalance,
            'balance_after' => $newBalance,
            'description' => $description,
            'observation' => $observation,
            'created_by' => Auth::id(),
        ]);

        $this->update([
            'balance' => $newBalance,
            'total_received' => $this->total_received + $amount,
        ]);

        return $transaction;
    }

    public function purchaseProduct(array $productData, ?string $observation = null): CashBoxTransaction
    {
        $amount = $productData['total_price'];
        $oldBalance = $this->balance;
        $newBalance = $oldBalance - $amount;

        if ($newBalance < 0) {
            throw new \Exception('Saldo insuficiente para esta compra.');
        }

        $transaction = $this->transactions()->create([
            'company_id' => $this->company_id,
            'type' => self::TYPE_COMPRA,
            'amount' => -$amount,
            'balance_before' => $oldBalance,
            'balance_after' => $newBalance,
            'description' => "Compra: {$productData['product_name']}",
            'observation' => $observation,
            'created_by' => Auth::id(),
        ]);

        InformalPurchase::create([
            'cash_box_id' => $this->id,
            'transaction_id' => $transaction->id,
            'company_id' => $this->company_id,
            'product_name' => $productData['product_name'],
            'category' => $productData['category'] ?? null,
            'quantity' => $productData['quantity'],
            'unit' => $productData['unit'],
            'unit_price' => $productData['unit_price'],
            'total_price' => $productData['total_price'],
            'supplier' => $productData['supplier'] ?? null,
            'purchase_date' => $productData['purchase_date'] ?? now(),
            'expiry_date' => $productData['expiry_date'] ?? null,
            'minimum_stock' => $productData['minimum_stock'] ?? null,
            'batch_code' => $productData['batch_code'] ?? null,
            'notes' => $productData['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        $this->update([
            'balance' => $newBalance,
            'total_spent' => $this->total_spent + $amount,
        ]);

        return $transaction;
    }
}
