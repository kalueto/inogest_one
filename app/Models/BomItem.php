<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class BomItem extends Model
{
    use HasUuids, BelongsToCompany;

    protected $table = 'bom_items';

    protected $fillable = [
        'bom_id',
        'product_id',
        'product_name',
        'quantity_used',
        'gross_weight',
        'net_weight',
        'unit',
        'fc',
        'unit_price',
        'total_cost',
        'waste_percentage',
        'yield_percentage',
        'sort_order',
    ];

    protected $casts = [
        'quantity_used'    => 'decimal:3',
        'gross_weight'     => 'decimal:3',
        'net_weight'       => 'decimal:3',
        'fc'               => 'decimal:4',
        'unit_price'       => 'decimal:4',
        'total_cost'       => 'decimal:2',
        'waste_percentage' => 'decimal:2',
        'yield_percentage' => 'decimal:2',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────
    public function bom()
    {
        return $this->belongsTo(BillOfMaterials::class, 'bom_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ── Cálculos automáticos ──────────────────────────────────────────

    /**
     * Calcula automaticamente os campos derivados antes de guardar.
     */
    protected static function booted(): void
    {
        static::saving(function (self $item) {
            // FC = peso_bruto / peso_liquido
            if ($item->net_weight > 0) {
                $item->fc = round(
                    $item->gross_weight / $item->net_weight, 4
                );
            }

            // Desperdício % = ((bruto - liquido) / bruto) × 100
            if ($item->gross_weight > 0) {
                $item->waste_percentage = round(
                    (($item->gross_weight - $item->net_weight)
                    / $item->gross_weight) * 100,
                    2
                );
                // Rendimento % = 100 - desperdicio
                $item->yield_percentage = round(
                    100 - $item->waste_percentage, 2
                );
            }

            // Custo total = quantity_used × unit_price
            $item->total_cost = round(
                $item->quantity_used * $item->unit_price, 2
            );
        });

        // Após guardar item, recalcula total do BOM
        static::saved(function (self $item) {
            $item->bom->recalculateTotalCost();
        });

        static::deleted(function (self $item) {
            $item->bom->recalculateTotalCost();
        });
    }

    /**
     * Tenta ligar ao Product pelo nome (match case-insensitive).
     */
    public static function resolveProductId(
        string $companyId,
        string $productName
    ): ?string {
        return Product::where('company_id', $companyId)
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($productName))])
            ->value('id');
    }
}
