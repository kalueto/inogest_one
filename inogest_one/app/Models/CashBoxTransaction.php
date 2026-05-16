<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CashBoxTransaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'cash_box_id',
        'company_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'observation',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function informalPurchase()
    {
        return $this->hasOne(InformalPurchase::class, 'transaction_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
