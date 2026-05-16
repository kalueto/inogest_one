<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class SalesMirror extends Model
{
    use HasFactory, BelongsToCompany, HasUuids, SoftDeletes;

    protected $table = 'sales_mirrors';

    protected $fillable = [
        'company_id',
        'sale_date',
        'product_id',
        'product_code',
        'product_name_raw',
        'quantity_sold',
        'unit_price',
        'amount',
        'discount_amount',
        'cost_amount',
        'profit_amount',
        'cost_margin',
        'profit_margin',
        'channel',
        'product_yield_id',
        'operational_area_id',
        'ingredients_consumed',
        'real_cost',
        'stock_deducted',
        'deducted_at',
        'deduction_errors',
        'notes',
        'user_id',
        'area_id',
        'bom_matched',
        'import_source',
        'import_log_id',
        'inventory_processed',
        'processed_at',
        'processing_hash',
        'processing_operator',
        'processing_origin',
    ];

    protected $casts = [
        'sale_date'       => 'date',
        'quantity_sold'   => 'decimal:2',
        'unit_price'      => 'decimal:2',
        'amount'          => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'cost_amount'     => 'decimal:2',
        'profit_amount'   => 'decimal:2',
        'cost_margin'     => 'decimal:2',
        'profit_margin'   => 'decimal:2',
        'bom_matched'     => 'boolean',
        'stock_deducted'  => 'boolean',
        'ingredients_consumed' => 'array',
        'deducted_at'     => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function productYield()
    {
        return $this->belongsTo(ProductYield::class, 'product_yield_id');
    }

    public function operationalArea()
    {
        return $this->belongsTo(OperationalArea::class, 'operational_area_id');
    }

    /**
     * Nome de exibição: usa o produto vinculado ou o nome bruto importado.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->product->name ?? $this->product_name_raw ?? 'Produto desconhecido';
    }
}
