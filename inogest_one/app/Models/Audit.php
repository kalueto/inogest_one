<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Audit extends Model
{
    use HasFactory, HasUuids, BelongsToCompany;

    const UPDATED_AT = null; // Audits são imutáveis

    // Ações de auditoria
    const ACTION_CREATED = 'created';
    const ACTION_UPDATED = 'updated';
    const ACTION_DELETED = 'deleted';
    const ACTION_APPROVED = 'approved';
    const ACTION_REJECTED = 'rejected';
    const ACTION_FINALIZED = 'finalized';
    const ACTION_CANCELLED = 'cancelled';
    const ACTION_DELIVERED = 'delivered';
    const ACTION_REGISTERED = 'registered';
    const ACTION_TRANSFERRED = 'transferred';
    const ACTION_RESET = 'reset';

    protected $fillable = [
        'company_id',
        'auditable_type',
        'auditable_id',
        'action',
        'actor_id',
        'actor_role',
        'before',
        'after',
        'audit_note',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
        'created_at' => 'datetime',
    ];

    // --- Relacionamentos ---

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // --- Scopes ---

    public function scopeForModel($query, string $type, string $id)
    {
        return $query->where('auditable_type', $type)
                     ->where('auditable_id', $id);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByActor($query, string $actorId)
    {
        return $query->where('actor_id', $actorId);
    }

    public function scopeByPeriod($query, ?string $from, ?string $to)
    {
        return $query
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to));
    }

    // --- Métodos de Instância ---

    /**
     * Obter diferenças entre before e after
     */
    public function getChanges(): array
    {
        if (!$this->before || !$this->after) {
            return [];
        }

        $changes = [];
        foreach ($this->after as $key => $newValue) {
            $oldValue = $this->before[$key] ?? null;
            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }

    /**
     * Obter label da ação
     */
    public function getActionLabel(): string
    {
        return match($this->action) {
            self::ACTION_CREATED => 'Criado',
            self::ACTION_UPDATED => 'Atualizado',
            self::ACTION_DELETED => 'Excluído',
            self::ACTION_APPROVED => 'Aprovado',
            self::ACTION_REJECTED => 'Rejeitado',
            self::ACTION_FINALIZED => 'Finalizado',
            self::ACTION_CANCELLED => 'Cancelado',
            self::ACTION_DELIVERED => 'Entregue',
            self::ACTION_REGISTERED => 'Registrado',
            self::ACTION_TRANSFERRED => 'Transferido',
            self::ACTION_RESET => 'Reset de Dados',
            default => ucfirst($this->action),
        };
    }

    /**
     * Obter cor do badge baseado na ação
     */
    public function getActionBadgeColor(): string
    {
        return match($this->action) {
            self::ACTION_CREATED, self::ACTION_REGISTERED => 'green',
            self::ACTION_UPDATED => 'blue',
            self::ACTION_DELETED, self::ACTION_CANCELLED => 'red',
            self::ACTION_APPROVED, self::ACTION_FINALIZED => 'green',
            self::ACTION_REJECTED => 'red',
            self::ACTION_DELIVERED, self::ACTION_TRANSFERRED => 'purple',
            self::ACTION_RESET => 'red',
            default => 'gray',
        };
    }
}
