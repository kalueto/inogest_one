<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class ShiftInventoryItem extends Model
{
    use HasFactory, SoftDeletes, HasUuids, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'shift_inventory_id',
        'product_id',
        'expected_quantity',
        'physical_quantity',
        'deviation_quantity',
        'deviation_value',
        'notes',
    ];

    protected $casts = [
        'expected_quantity' => 'decimal:2',
        'physical_quantity' => 'decimal:2',
        'deviation_quantity' => 'decimal:2',
        'deviation_value' => 'decimal:2',
    ];

    public function shiftInventory()
    {
        return $this->belongsTo(ShiftInventory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate deviation (physical - expected)
     */
    public function calculateDeviation(): void
    {
        $this->deviation_quantity = $this->physical_quantity - $this->expected_quantity;
        
        // Get product cost for loss valuation
        if ($this->deviation_quantity != 0) {
            $product = $this->product;
            $unitCost = $product->unit_price ?? 0;
            $this->deviation_value = $this->deviation_quantity * $unitCost;
        } else {
            $this->deviation_value = 0;
        }
        
        $this->save();
    }

    /**
     * Is there a deviation (loss or surplus)?
     */
    public function hasDeviation(): bool
    {
        return $this->deviation_quantity != 0;
    }

    /**
     * Is this a loss (negative deviation)?
     */
    public function isLoss(): bool
    {
        return $this->deviation_quantity < 0;
    }

    /**
     * Is this a surplus (positive deviation)?
     */
    public function isSurplus(): bool
    {
        return $this->deviation_quantity > 0;
    }
}
