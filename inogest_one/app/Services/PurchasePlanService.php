<?php

namespace App\Services;

use App\Models\PurchasePlan;
use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchasePlanService
{
    /**
     * Consolidar múltiplas requisições num plano de compras mestre
     * 
     * @param array $requestIds Array de IDs de PurchaseRequest
     * @param array $data ['data_prevista', 'observacoes']
     * @return PurchasePlan
     * @throws \Exception
     */
    public function consolidate(array $requestIds, array $data = []): PurchasePlan
    {
        if (empty($requestIds)) {
            throw new \Exception('Selecione pelo menos uma requisição para consolidar.');
        }

        return DB::transaction(function () use ($requestIds, $data) {
            // Validar que todas as requisições estão validadas
            $requests = PurchaseRequest::whereIn('id', $requestIds)
                ->where('status', PurchaseRequest::STATUS_VALIDADO)
                ->get();

            if ($requests->count() !== count($requestIds)) {
                throw new \Exception('Apenas requisições validadas podem ser consolidadas.');
            }

            // Criar plano de compras
            $plan = PurchasePlan::create([
                'manager_id' => Auth::id(),
                'status' => PurchasePlan::STATUS_RASCUNHO,
                'data_prevista' => $data['data_prevista'] ?? now()->addDays(7),
                'observacoes' => $data['observacoes'] ?? null,
                'valor_total_plano' => 0, // Será calculado
            ]);

            // Vincular requisições ao plano
            $plan->purchaseRequests()->attach($requestIds);

            // Atualizar status das requisições
            PurchaseRequest::whereIn('id', $requestIds)
                ->update(['status' => PurchaseRequest::STATUS_EM_PLANO]);

            // Recalcular total do plano
            $plan->recalcularTotal();

            \Log::info('Plano de compras consolidado', [
                'plan_id' => $plan->id,
                'manager' => Auth::user()->name,
                'requests_count' => $requests->count(),
                'total_value' => $plan->valor_total_plano,
            ]);

            return $plan;
        });
    }

    /**
     * Aprovar plano de compras
     * 
     * @param PurchasePlan $plan
     * @return bool
     */
    public function approvePlan(PurchasePlan $plan): bool
    {
        if (!$plan->isRascunho()) {
            throw new \Exception('Apenas planos em rascunho podem ser aprovados.');
        }

        $plan->update(['status' => PurchasePlan::STATUS_APROVADO]);

        \Log::info('Plano de compras aprovado', [
            'plan_id' => $plan->id,
            'approved_by' => Auth::user()->name,
            'total_value' => $plan->valor_total_plano,
        ]);

        return true;
    }

    /**
     * Marcar plano como em compras
     * 
     * @param PurchasePlan $plan
     * @return bool
     */
    public function startPurchasing(PurchasePlan $plan): bool
    {
        if (!$plan->isAprovado()) {
            throw new \Exception('Apenas planos aprovados podem iniciar compras.');
        }

        $plan->update(['status' => PurchasePlan::STATUS_EM_COMPRAS]);

        \Log::info('Plano de compras iniciado', [
            'plan_id' => $plan->id,
            'started_by' => Auth::user()->name,
        ]);

        return true;
    }

    /**
     * Concluir plano de compras
     * 
     * @param PurchasePlan $plan
     * @return bool
     */
    public function completePlan(PurchasePlan $plan): bool
    {
        $plan->update(['status' => PurchasePlan::STATUS_CONCLUIDO]);

        \Log::info('Plano de compras concluído', [
            'plan_id' => $plan->id,
            'completed_by' => Auth::user()->name,
        ]);

        return true;
    }

    /**
     * Gerar relatório consolidado do plano
     * Agrupa itens por área e produto
     * 
     * @param PurchasePlan $plan
     * @return array
     */
    public function generateReport(PurchasePlan $plan): array
    {
        $report = [
            'plan' => $plan,
            'by_area' => $plan->getItemsGroupedByArea(),
            'consolidated' => $plan->getConsolidatedItems(),
            'summary' => [
                'total_requests' => $plan->purchaseRequests()->count(),
                'total_items' => 0,
                'total_products' => 0,
                'total_value' => $plan->valor_total_plano,
            ],
        ];

        // Calcular totais
        foreach ($report['by_area'] as $areaData) {
            $report['summary']['total_items'] += count($areaData['items']);
        }
        $report['summary']['total_products'] = count($report['consolidated']);

        return $report;
    }

    /**
     * Comparar valor do plano com saldo disponível em caixa
     * 
     * @param PurchasePlan $plan
     * @return array ['saldo_disponivel', 'valor_plano', 'diferenca', 'suficiente']
     */
    public function compareWithCashBox(PurchasePlan $plan): array
    {
        // Buscar saldo atual do caixa
        $saldoDisponivel = DB::table('cash_boxes')
            ->where('company_id', $plan->company_id)
            ->sum(DB::raw('CASE WHEN type = \'entrada\' THEN amount ELSE -amount END'));

        $valorPlano = (float) $plan->valor_total_plano;
        $diferenca = $saldoDisponivel - $valorPlano;

        return [
            'saldo_disponivel' => $saldoDisponivel,
            'valor_plano' => $valorPlano,
            'diferenca' => $diferenca,
            'suficiente' => $diferenca >= 0,
            'percentual_uso' => $saldoDisponivel > 0 ? ($valorPlano / $saldoDisponivel) * 100 : 0,
        ];
    }

    /**
     * Remover requisição de um plano (apenas se plano estiver em rascunho)
     * 
     * @param PurchasePlan $plan
     * @param string $requestId
     * @return bool
     */
    public function removeRequestFromPlan(PurchasePlan $plan, string $requestId): bool
    {
        if (!$plan->isRascunho()) {
            throw new \Exception('Apenas planos em rascunho podem ser editados.');
        }

        // Desvincular requisição
        $plan->purchaseRequests()->detach($requestId);

        // Voltar status da requisição para validado
        PurchaseRequest::where('id', $requestId)
            ->update(['status' => PurchaseRequest::STATUS_VALIDADO]);

        // Recalcular total
        $plan->recalcularTotal();

        \Log::info('Requisição removida do plano', [
            'plan_id' => $plan->id,
            'request_id' => $requestId,
            'removed_by' => Auth::user()->name,
        ]);

        return true;
    }

    /**
     * Obter estatísticas de planos
     * 
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'rascunhos' => PurchasePlan::rascunho()->count(),
            'aprovados' => PurchasePlan::aprovado()->count(),
            'em_compras' => PurchasePlan::where('status', PurchasePlan::STATUS_EM_COMPRAS)->count(),
            'concluidos' => PurchasePlan::where('status', PurchasePlan::STATUS_CONCLUIDO)->count(),
            'valor_total_aprovados' => PurchasePlan::aprovado()->sum('valor_total_plano'),
        ];
    }
}
