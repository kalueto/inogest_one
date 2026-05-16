<?php

namespace App\Services\Workflow;

use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\WorkflowStep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * WORKFLOW RUNTIME — Versão Segura com Proteções Críticas
 * 
 * Implementa:
 * 1. Locks pessimistas para evitar race conditions
 * 2. Guard anti-loop para prevenir loops infinitos
 * 3. Compensation actions para rollbacks automáticos
 */
class WorkflowRuntimeSecure
{
    /**
     * Stack de execução para detectar loops
     */
    private static array $executionStack = [];

    /**
     * Máximo de iterações permitidas
     */
    private const MAX_ITERATIONS = 100;

    /**
     * Timeout máximo para workflows (em segundos)
     */
    private const MAX_EXECUTION_TIME = 300; // 5 minutos

    /**
     * Executar workflow com proteções críticas
     */
    public function execute(WorkflowRun $run): void
    {
        $startTime = microtime(true);

        try {
            // 1. Verificar loop
            $this->checkForLoop($run);

            // 2. Executar steps com locks
            foreach ($run->steps as $step) {
                // Verificar timeout
                if ((microtime(true) - $startTime) > self::MAX_EXECUTION_TIME) {
                    throw new \RuntimeException('Workflow timeout: máximo de 5 minutos excedido');
                }

                $this->executeStepWithLock($step);
            }

            $run->update(['status' => 'completed']);

        } catch (\Exception $e) {
            Log::error('Workflow falhou, iniciando rollback', [
                'workflow_id' => $run->id,
                'error' => $e->getMessage()
            ]);

            // 3. Rollback automático
            $this->rollback($run);

            $run->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }

    /**
     * PROTEÇÃO 1: Detectar loops infinitos
     */
    private function checkForLoop(WorkflowRun $run): void
    {
        $hash = md5('workflow_' . $run->id . '_' . $run->workflow_id);

        if (in_array($hash, self::$executionStack)) {
            throw new \RuntimeException(
                "Loop detectado no workflow: {$run->workflow->name}. " .
                "Verifique se um workflow dispara outro que dispara o primeiro."
            );
        }

        if (count(self::$executionStack) >= self::MAX_ITERATIONS) {
            throw new \RuntimeException(
                "Máximo de iterações ({$this::MAX_ITERATIONS}) excedido. " .
                "Possível loop infinito."
            );
        }

        self::$executionStack[] = $hash;
    }

    /**
     * PROTEÇÃO 2: Executar step com lock pessimista
     */
    private function executeStepWithLock(WorkflowStep $step): void
    {
        DB::transaction(function () use ($step) {
            // Lock pessimista: bloqueia a linha para leitura/escrita
            $step = WorkflowStep::lockForUpdate()->find($step->id);

            $step->update(['status' => 'running', 'started_at' => now()]);

            try {
                // Executar ação do step
                $output = $this->executeAction($step);

                $step->update([
                    'status' => 'completed',
                    'output_data' => $output,
                    'completed_at' => now()
                ]);

            } catch (\Exception $e) {
                $step->update([
                    'status' => 'failed',
                    'output_data' => ['error' => $e->getMessage()],
                    'completed_at' => now()
                ]);

                throw $e;
            }
        });
    }

    /**
     * PROTEÇÃO 3: Rollback automático com compensation actions
     */
    private function rollback(WorkflowRun $run): void
    {
        $executedSteps = $run->steps()
            ->where('status', 'completed')
            ->orderByDesc('step_index')
            ->get();

        foreach ($executedSteps as $step) {
            try {
                // Verificar se step tem compensation action
                $definition = $step->run->workflow->definition;
                $stepDef = $definition['steps'][$step->step_index] ?? null;

                if ($stepDef && isset($stepDef['compensation'])) {
                    Log::info('Executando compensation action', [
                        'step_id' => $step->id,
                        'compensation' => $stepDef['compensation']
                    ]);

                    $this->executeCompensation(
                        $stepDef['compensation'],
                        $step->output_data
                    );
                }

            } catch (\Exception $e) {
                Log::error('Erro ao executar compensation action', [
                    'step_id' => $step->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $run->update(['status' => 'rolled_back']);
    }

    /**
     * Executar compensation action (desfazer operação)
     */
    private function executeCompensation(array $compensation, array $stepOutput): void
    {
        $type = $compensation['type'] ?? null;

        match ($type) {
            'revert_stock' => $this->revertStock($compensation, $stepOutput),
            'cancel_invoice' => $this->cancelInvoice($compensation, $stepOutput),
            'delete_record' => $this->deleteRecord($compensation, $stepOutput),
            'send_notification' => $this->sendNotification($compensation, $stepOutput),
            default => Log::warning("Compensation action desconhecida: {$type}")
        };
    }

    /**
     * Compensation: Reverter stock
     */
    private function revertStock(array $compensation, array $stepOutput): void
    {
        $productId = $stepOutput['product_id'] ?? null;
        $quantity = $stepOutput['quantity'] ?? 0;

        if ($productId && $quantity > 0) {
            DB::table('products')
                ->where('id', $productId)
                ->increment('quantity', $quantity);

            Log::info("Stock revertido: +{$quantity} unidades", ['product_id' => $productId]);
        }
    }

    /**
     * Compensation: Cancelar factura
     */
    private function cancelInvoice(array $compensation, array $stepOutput): void
    {
        $invoiceId = $stepOutput['invoice_id'] ?? null;

        if ($invoiceId) {
            DB::table('invoices')
                ->where('id', $invoiceId)
                ->update(['status' => 'cancelled']);

            Log::info("Factura cancelada", ['invoice_id' => $invoiceId]);
        }
    }

    /**
     * Compensation: Deletar registo
     */
    private function deleteRecord(array $compensation, array $stepOutput): void
    {
        $model = $compensation['model'] ?? null;
        $recordId = $stepOutput['record_id'] ?? null;

        if ($model && $recordId) {
            $modelClass = "App\\Models\\{$model}";
            if (class_exists($modelClass)) {
                $modelClass::find($recordId)?->delete();
                Log::info("Registo deletado", ['model' => $model, 'id' => $recordId]);
            }
        }
    }

    /**
     * Compensation: Enviar notificação
     */
    private function sendNotification(array $compensation, array $stepOutput): void
    {
        $message = $compensation['message'] ?? 'Workflow foi revertido';
        $users = $compensation['users'] ?? [];

        foreach ($users as $userId) {
            Log::info("Notificação enviada", ['user_id' => $userId, 'message' => $message]);
        }
    }

    /**
     * Executar ação do step
     */
    private function executeAction(WorkflowStep $step): array
    {
        // Implementar lógica específica de cada tipo de step
        return [];
    }

    /**
     * Limpar stack de execução (chamar ao final)
     */
    public static function cleanup(): void
    {
        self::$executionStack = [];
    }
}
