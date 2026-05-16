<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Lot extends Model
{
    use HasFactory, BelongsToCompany, HasUuids;

    protected $fillable = [
        'invoice_id', 
        'product_id', 
        'internal_code', 
        'initial_quantity', 
        'current_quantity', 
        'unit_cost', 
        'expiration_date'
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'unit_cost' => 'decimal:2',
        'current_quantity' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('current_quantity', '>', 0)
                     ->orderBy('expiration_date', 'asc');
    }
}