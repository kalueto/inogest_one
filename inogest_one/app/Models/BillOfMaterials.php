<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\BelongsToCompany;

class BillOfMaterials extends Model
{
    use HasUuids, SoftDeletes, BelongsToCompany, HasFactory;

    protected $table = 'bill_of_materials';

    protected $fillable = [
        'created_by',
        'area_id',
        'product_id',
        'name',
        'category',
        'portion_quantity',
        'total_cost',
        'selling_price',
        'preparation_method',
        'recipe_date',
        'version',
        'is_active',
    ];

    protected $casts = [
        'total_cost'      => 'decimal:2',
        'selling_price'   => 'decimal:2',
        'portion_quantity'=> 'integer',
        'is_active'       => 'boolean',
        'recipe_date'     => 'date',
    ];

    // ── Categorias disponíveis ────────────────────────────────────────
    const CATEGORIES = [
        'Petiscos',
        'Sopas',
        'Grelhados',
        'Pratos de Frigideira',
        'Peixes e Mariscos',
        'Hambúrgueres e Sandes',
        'Ovos e Omeletes',
        'Espetadas',
        'Outros',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────
    public function items()
    {
        return $this->hasMany(BomItem::class, 'bom_id')
                    ->orderBy('sort_order');
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ────────────────────────────────────────────────────────
    public function scopeActive(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory(\Illuminate\Database\Eloquent\Builder $query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByArea(\Illuminate\Database\Eloquent\Builder $query, string $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    /**
     * Recalcula e actualiza o custo total com base nos items.
     */
    public function recalculateTotalCost(): void
    {
        $total = $this->items()->sum('total_cost');
        $this->update(['total_cost' => $total]);
    }

    /**
     * Calcula a margem de lucro se tiver preço de venda.
     */
    public function getProfitMarginAttribute(): ?float
    {
        if (!$this->selling_price || $this->selling_price <= 0) {
            return null;
        }
        return round(
            (($this->selling_price - $this->total_cost)
            / $this->selling_price) * 100,
            2
        );
    }

    /**
     * Custo por porção (caso portion_quantity > 1).
     */
    public function getCostPerPortionAttribute(): float
    {
        if ($this->portion_quantity <= 0) return $this->total_cost;
        return round($this->total_cost / $this->portion_quantity, 2);
    }

    /**
     * Retorna lista de ingredientes formatada para
     * desconto automático no stock da área.
     * Usado pelo módulo de Fecho de Turno.
     */
    public function getIngredientsForStockDeduction(): array
    {
        return $this->items()
            ->whereNotNull('product_id')
            ->get()
            ->map(fn($item) => [
                'product_id'    => $item->product_id,
                'product_name'  => $item->product_name,
                'quantity_used' => $item->quantity_used,
                'unit'          => $item->unit,
            ])
            ->toArray();
    }
}
