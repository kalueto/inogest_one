<?php

namespace App\Services\Workflow;

use App\Services\AIService;
use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\SmartTask;
use App\Models\Workflow\ApprovalFlow;
use Illuminate\Support\Facades\Cache;

class AIWorkflowAssistant
{
    protected AIService $ai;

    public function __construct(AIService $ai)
    {
        $this->ai = $ai;
    }

    /**
     * Gera insights inteligentes sobre workflows usando Groq
     */
    public function generateInsights(): array
    {
        return Cache::remember('workflow_ai_insights', 300, function () {
            $stats = $this->getWorkflowStats();
            
            $prompt = $this->buildInsightsPrompt($stats);
            $response = $this->ai->ask($prompt, 'groq');

            return $this->parseInsights($response);
        });
    }

    /**
     * Analisa uma tarefa e sugere prioridade usando IA
     */
    public function analyzePriority(SmartTask $task): array
    {
        $prompt = "Analisa esta tarefa e sugere a prioridade (critical, high, medium, low):

Título: {$task->title}
Descrição: {$task->description}
Prazo: " . ($task->due_at ? $task->due_at->format('Y-m-d H:i') : 'Sem prazo') . "

Responde APENAS com JSON:
{
  \"priority\": \"high\",
  \"reasoning\": \"explicação breve\",
  \"estimated_time\": \"30 minutos\"
}";

        $response = $this->ai->ask($prompt, 'groq');
        return $this->parseJson($response);
    }

    /**
     * Sugere aprovação ou rejeição baseado em contexto
     */
    public function suggestApprovalDecision(ApprovalFlow $flow): array
    {
        $context = $this->buildApprovalContext($flow);
        
        $prompt = "Analisa este pedido de aprovação e sugere uma decisão:

{$context}

Responde APENAS com JSON:
{
  \"recommendation\": \"approve\" ou \"reject\" ou \"review\",
  \"confidence\": 0.85,
  \"reasoning\": \"explicação detalhada\",
  \"risk_factors\": [\"factor1\", \"factor2\"]
}";

        $response = $this->ai->ask($prompt, 'groq');
        return $this->parseJson($response);
    }

    /**
     * Prevê tempo de conclusão de workflow
     */
    public function predictCompletionTime(WorkflowRun $run): array
    {
        $historicalData = $this->getHistoricalData($run->definition_id);
        
        $prompt = "Baseado nestes dados históricos de execução de workflows similares:

{$historicalData}

Workflow atual: {$run->definition->name}
Etapa atual: {$run->current_step}
Iniciado há: {$run->created_at->diffForHumans()}

Prevê o tempo restante. Responde APENAS com JSON:
{
  \"estimated_minutes\": 45,
  \"confidence\": 0.75,
  \"bottlenecks\": [\"aprovação financeira\"],
  \"suggestion\": \"dica para acelerar\"
}";

        $response = $this->ai->ask($prompt, 'groq');
        return $this->parseJson($response);
    }

    /**
     * Gera sugestões de otimização de workflows
     */
    public function suggestOptimizations(): array
    {
        $workflows = WorkflowRun::with('definition')
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        $stats = [
            'total' => $workflows->count(),
            'failed' => $workflows->where('status', 'failed')->count(),
            'avg_duration' => $workflows->avg('duration_minutes'),
            'slowest' => $workflows->sortByDesc('duration_minutes')->take(3)->pluck('definition.name'),
        ];

        $prompt = "Analisa estas estatísticas de workflows dos últimos 30 dias:

Total de execuções: {$stats['total']}
Falhas: {$stats['failed']}
Duração média: {$stats['avg_duration']} minutos
Workflows mais lentos: " . implode(', ', $stats['slowest']->toArray()) . "

Sugere 3 otimizações práticas. Responde APENAS com JSON:
{
  \"optimizations\": [
    {
      \"title\": \"título curto\",
      \"description\": \"descrição\",
      \"impact\": \"high/medium/low\",
      \"effort\": \"low/medium/high\"
    }
  ]
}";

        $response = $this->ai->ask($prompt, 'groq');
        return $this->parseJson($response);
    }

    /**
     * Detecta anomalias em execuções de workflows
     */
    public function detectAnomalies(): array
    {
        $recentRuns = WorkflowRun::where('created_at', '>=', now()->subHours(24))
            ->with('definition')
            ->get();

        $anomalies = [];

        foreach ($recentRuns as $run) {
            if ($run->duration_minutes > 120 || $run->status === 'failed') {
                $prompt = "Analisa esta execução anómala de workflow:

Workflow: {$run->definition->name}
Status: {$run->status}
Duração: {$run->duration_minutes} minutos
Erro: {$run->error_message}

Identifica a causa provável. Responde APENAS com JSON:
{
  \"cause\": \"causa identificada\",
  \"severity\": \"critical/high/medium/low\",
  \"action\": \"ação recomendada\"
}";

                $response = $this->ai->ask($prompt, 'groq');
                $anomalies[] = array_merge(['run_id' => $run->id], $this->parseJson($response));
            }
        }

        return $anomalies;
    }

    // ── Private Helpers ──────────────────────────────────────────────

    private function getWorkflowStats(): array
    {
        return [
            'active' => WorkflowRun::where('status', 'running')->count(),
            'pending_approvals' => ApprovalFlow::where('status', 'pending')->count(),
            'pending_tasks' => SmartTask::where('status', 'pending')->count(),
            'failed_24h' => WorkflowRun::where('status', 'failed')
                ->where('created_at', '>=', now()->subHours(24))
                ->count(),
        ];
    }

    private function buildInsightsPrompt(array $stats): string
    {
        return "Analisa estas métricas de automação industrial:

- Workflows ativos: {$stats['active']}
- Aprovações pendentes: {$stats['pending_approvals']}
- Tarefas pendentes: {$stats['pending_tasks']}
- Falhas nas últimas 24h: {$stats['failed_24h']}

Gera 2 insights acionáveis. Responde APENAS com JSON:
{
  \"insights\": [
    {
      \"title\": \"título curto\",
      \"suggestion\": \"sugestão prática\",
      \"type\": \"suggestion\" ou \"alert\" ou \"optimization\"
    }
  ]
}";
    }

    private function buildApprovalContext(ApprovalFlow $flow): string
    {
        $context = "Tipo: " . ($flow->approvable_type ?? 'Workflow') . "\n";
        $context .= "Nível atual: {$flow->current_level} de {$flow->total_levels}\n";
        $context .= "Criado: {$flow->created_at->diffForHumans()}\n";
        
        if ($flow->metadata) {
            $context .= "Contexto adicional: " . json_encode($flow->metadata) . "\n";
        }

        return $context;
    }

    private function getHistoricalData(string $definitionId): string
    {
        $historical = WorkflowRun::where('definition_id', $definitionId)
            ->where('status', 'completed')
            ->latest()
            ->limit(10)
            ->get(['duration_minutes', 'created_at']);

        return $historical->map(fn($r) => 
            "Duração: {$r->duration_minutes}min"
        )->implode(', ');
    }

    private function parseInsights(string $response): array
    {
        $data = $this->parseJson($response);
        return $data['insights'] ?? [
            [
                'title' => 'Sistema Operacional',
                'suggestion' => 'Workflows funcionando normalmente.',
                'type' => 'suggestion'
            ]
        ];
    }

    private function parseJson(string $response): array
    {
        // Remove markdown code blocks se existirem
        $response = preg_replace('/```json\s*|\s*```/', '', $response);
        $response = trim($response);

        try {
            return json_decode($response, true) ?? [];
        } catch (\Exception $e) {
            return ['error' => 'Falha ao processar resposta da IA'];
        }
    }
}
