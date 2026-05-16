<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchasePlan extends Model
{
    use HasFactory, HasUuids, BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'manager_id',
        'status',
        'valor_total_plano',
        'data_prevista',
        'observacoes',
    ];

    protected $casts = [
        'valor_total_plano' => 'decimal:2',
        'data_prevista' => 'date',
    ];

    // Status disponíveis
    const STATUS_RASCUNHO = 'rascunho';
    const STATUS_APROVADO = 'aprovado';
    const STATUS_EM_COMPRAS = 'em_compras';
    const STATUS_CONCLUIDO = 'concluido';

    // ── Relacionamentos ───────────────────────────────────────────────

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function purchaseRequests(): BelongsToMany
    {
        return $this->belongsToMany(
            PurchaseRequest::class,
            'purchase_plan_requests',
            'purchase_plan_id',
            'purchase_request_id'
        )->withTimestamps();
    }

    // ── Scopes ────────────────────────────────────────────────────────

    public function scopeRascunho($query)
    {
        return $query->where('status', self::STATUS_RASCUNHO);
    }

    public function scopeAprovado($query)
    {
        return $query->where('status', self::STATUS_APROVADO);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public function isRascunho(): bool
    {
        return $this->status === self::STATUS_RASCUNHO;
    }

    public function isAprovado(): bool
    {
        return $this->status === self::STATUS_APROVADO;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_RASCUNHO => 'Rascunho',
            self::STATUS_APROVADO => 'Aprovado',
            self::STATUS_EM_COMPRAS => 'Em Compras',
            self::STATUS_CONCLUIDO => 'Concluído',
            default => 'Desconhecido',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_RASCUNHO => 'secondary',
            self::STATUS_APROVADO => 'success',
            self::STATUS_EM_COMPRAS => 'info',
            self::STATUS_CONCLUIDO => 'primary',
            default => 'secondary',
        };
    }

    /**
     * Recalcular valor total do plano baseado nas requisições vinculadas
     */
    public function recalcularTotal(): void
    {
        $this->valor_total_plano = $this->purchaseRequests()->sum('total_estimado');
        $this->save();
    }

    /**
     * Obter itens agrupados por área
     * Retorna array com estrutura: ['area_name' => ['items' => [...], 'subtotal' => X]]
     */
    public function getItemsGroupedByArea(): array
    {
        $grouped = [];

        foreach ($this->purchaseRequests()->with(['area', 'items.product'])->get() as $request) {
            $areaName = $request->area->name ?? 'Sem Área';

            if (!isset($grouped[$areaName])) {
                $grouped[$areaName] = [
                    'area' => $request->area,
                    'items' => [],
                    'subtotal' => 0,
                ];
            }

            foreach ($request->items as $item) {
                $grouped[$areaName]['items'][] = [
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                    'last_price' => $item->last_price,
                    'subtotal' => $item->subtotal_estimado,
                ];

                $grouped[$areaName]['subtotal'] += (float) $item->subtotal_estimado;
            }
        }

        return $grouped;
    }

    /**
     * Obter resumo consolidado de produtos (agrupando produtos duplicados)
     */
    public function getConsolidatedItems(): array
    {
        $consolidated = [];

        foreach ($this->purchaseRequests()->with('items.product')->get() as $request) {
            foreach ($request->items as $item) {
                $productId = $item->product_id;

                if (!isset($consolidated[$productId])) {
                    $consolidated[$productId] = [
                        'product' => $item->product,
                        'total_quantity' => 0,
                        'avg_price' => 0,
                        'total_value' => 0,
                        'areas' => [],
                    ];
                }

                $consolidated[$productId]['total_quantity'] += (float) $item->quantity;
                $consolidated[$productId]['total_value'] += (float) $item->subtotal_estimado;
                $consolidated[$productId]['areas'][] = $request->area->name ?? 'N/A';
            }
        }

        // Calcular preço médio
        foreach ($consolidated as $productId => &$data) {
            if ($data['total_quantity'] > 0) {
                $data['avg_price'] = $data['total_value'] / $data['total_quantity'];
            }
            $data['areas'] = array_unique($data['areas']);
        }

        return $consolidated;
    }
}
