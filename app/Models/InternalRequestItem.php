<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class InternalRequestItem extends Model
{
    use HasFactory, HasUuids, BelongsToCompany;

    protected $fillable = [
        'internal_request_id',
        'product_id',
        'quantity_requested',
        'quantity_approved',
        'notes',
    ];

    protected $casts = [
        'quantity_requested' => 'decimal:2',
        'quantity_approved' => 'decimal:2',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(InternalRequest::class, 'internal_request_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
