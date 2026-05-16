<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Invoice extends Model
{
    use HasFactory, BelongsToCompany, HasUuids;

    protected $fillable = [
        'supplier_id',
        'invoice_number',
        'issue_date',
        'purchase_date',
        'total_amount',
        'status',
        'document_path',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'purchase_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        parent::booted();
    }

    /**
     * Relacionamento: Fornecedor
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relacionamento: Itens da fatura
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Relacionamento: UsuÃ¡rio que criou
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope: Apenas faturas finalizadas
     */
    public function scopeFinalized($query)
    {
        return $query->where('status', 'FINALIZED');
    }

    /**
     * Scope: Buscar por nÃºmero ou fornecedor
     */
    public function scopeSearch($query, string $term)
    {
        return $query->where(function($q) use ($term) {
            $q->where('invoice_number', 'like', "%{$term}%")
              ->orWhereHas('supplier', function($q) use ($term) {
                  $q->where('company_name', 'like', "%{$term}%");
              });
        });
    }

    /**
     * Verificar se pode ser editada
     */
    public function canBeEdited(): bool
    {
        return $this->status === 'DRAFT';
    }

    /**
     * Verificar se pode ser finalizada
     */
    public function canBeFinalized(): bool
    {
        return $this->status === 'DRAFT' && $this->items()->count() > 0;
    }
}
