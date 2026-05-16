<?php

namespace App\Services;

use App\Models\Audit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Registrar auditoria
     *
     * @param Model $auditable Modelo sendo auditado
     * @param string $action Ação realizada (created, updated, approved, etc)
     * @param Model|null $actor Usuário que realizou a ação (null = system)
     * @param array|null $before Estado anterior
     * @param array|null $after Estado posterior
     * @param string|null $note Nota adicional
     * @return Audit|null
     */
    public static function record(
        Model $auditable,
        string $action,
        ?Model $actor = null,
        ?array $before = null,
        ?array $after = null,
        ?string $note = null
    ): ?Audit {
        try {
            // Resolver actor
            $actor = $actor ?? Auth::user();
            
            // Resolver company_id
            $companyId = self::resolveCompanyId($auditable, $actor);
            
            // Adicionar nota explicativa se company_id for null
            if ($companyId === null && $note === null) {
                $note = 'Operação global do sistema (sem contexto de empresa)';
            } elseif ($companyId === null && $note !== null) {
                $note = "[GLOBAL] {$note}";
            }

            // IMPORTANTE: Definir company_id no container antes de criar
            // para evitar erro do BelongsToCompany trait
            if ($companyId) {
                app()->instance('current_company_id', $companyId);
            }

            // Criar registro de auditoria
            $audit = new Audit([
                'company_id' => $companyId,
                'auditable_type' => get_class($auditable),
                'auditable_id' => $auditable->getKey(),
                'action' => $action,
                'actor_id' => $actor?->id,
                'actor_role' => $actor?->role,
                'before' => $before,
                'after' => $after,
                'audit_note' => $note,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
            
            // Forçar company_id antes de salvar (bypass do trait)
            $audit->company_id = $companyId;
            $audit->save();

            // Log para rastreabilidade
            \Log::info('Auditoria registrada', [
                'audit_id' => $audit->id,
                'auditable' => get_class($auditable) . ':' . $auditable->getKey(),
                'action' => $action,
                'actor' => $actor?->name ?? 'System',
                'company_id' => $companyId ?? 'GLOBAL',
            ]);

            return $audit;
        } catch (\Exception $e) {
            // Arquitetura Resiliente: Falha na auditoria não deve abortar a transação principal
            \Log::error('Falha crítica ao registrar auditoria', [
                'error' => $e->getMessage(),
                'auditable' => get_class($auditable) . ':' . $auditable->getKey(),
                'action' => $action
            ]);
            
            return null;
        }
    }

    /**
     * Registrar criação
     */
    public static function recordCreated(Model $model, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_CREATED,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Registrar atualização
     */
    public static function recordUpdated(Model $model, array $before, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_UPDATED,
            before: $before,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Registrar aprovação
     */
    public static function recordApproved(Model $model, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_APPROVED,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Registrar rejeição
     */
    public static function recordRejected(Model $model, string $reason): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_REJECTED,
            after: $model->getAttributes(),
            note: "Motivo: {$reason}"
        );
    }

    /**
     * Registrar finalização
     */
    public static function recordFinalized(Model $model, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_FINALIZED,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Registrar cancelamento
     */
    public static function recordCancelled(Model $model, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_CANCELLED,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Registrar registro (balance, etc)
     */
    public static function recordRegistered(Model $model, ?string $note = null): ?Audit
    {
        return self::record(
            auditable: $model,
            action: Audit::ACTION_REGISTERED,
            after: $model->getAttributes(),
            note: $note
        );
    }

    /**
     * Resolver company_id do contexto
     */
    private static function resolveCompanyId(Model $auditable, ?Model $actor): ?string
    {
        // 1. Tentar pegar do modelo auditável
        if (isset($auditable->company_id)) {
            return $auditable->company_id;
        }

        // 2. Tentar pegar do actor
        if ($actor && isset($actor->company_id)) {
            return $actor->company_id;
        }

        // 3. Tentar pegar do container (Super Admin context)
        if (app()->bound('current_company_id')) {
            return app('current_company_id');
        }

        // 4. Tentar pegar da sessão (Super Admin selected company)
        if (session()->has('selected_company_id')) {
            return session('selected_company_id');
        }

        // 5. Retornar null (operação global)
        return null;
    }

    /**
     * Obter histórico de auditoria para um modelo
     */
    public static function getHistory(Model $model, ?int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return Audit::forModel(get_class($model), $model->getKey())
            ->with('actor')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Obter estatísticas de auditoria
     */
    public static function getStats(?string $companyId = null, ?string $from = null, ?string $to = null): array
    {
        $query = Audit::query();

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($from || $to) {
            $query->byPeriod($from, $to);
        }

        return [
            'total' => $query->count(),
            'by_action' => $query->selectRaw('action, COUNT(*) as count')
                ->groupBy('action')
                ->pluck('count', 'action')
                ->toArray(),
            'by_actor' => $query->selectRaw('actor_id, COUNT(*) as count')
                ->whereNotNull('actor_id')
                ->groupBy('actor_id')
                ->with('actor:id,name')
                ->limit(10)
                ->get()
                ->pluck('count', 'actor.name')
                ->toArray(),
        ];
    }
}
