<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class InformalPurchase extends Model
{
    use HasUuids;

    protected $fillable = [
        'cash_box_id',
        'transaction_id',
        'company_id',
        'product_name',
        'category',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'supplier',
        'purchase_date',
        'expiry_date',
        'minimum_stock',
        'batch_code',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'minimum_stock' => 'decimal:3',
        'purchase_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function transaction()
    {
        return $this->belongsTo(CashBoxTransaction::class, 'transaction_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
