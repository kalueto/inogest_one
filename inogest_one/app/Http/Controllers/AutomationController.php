<?php

namespace App\Http\Controllers;

use App\Models\Workflow\WorkflowDefinition;
use App\Models\Workflow\WorkflowRun;
use App\Models\Workflow\SmartTask;
use App\Models\Workflow\ApprovalFlow;
use App\Services\Workflow\SmartTaskService;
use App\Services\Workflow\ApprovalEngine;
use App\Services\Workflow\AIWorkflowAssistant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutomationController extends Controller
{
    /**
     * Dashboard de Automação
     */
    public function index()
    {
        $stats = [
            'active_workflows' => WorkflowRun::where('status', 'running')->count(),
            'pending_approvals' => ApprovalFlow::where('status', 'pending')->count(),
            'pending_tasks' => SmartTask::where('status', 'pending')->count(),
            'health' => automationHealth(),
        ];

        $recentRuns = WorkflowRun::with('definition')
            ->latest()
            ->limit(10)
            ->get();

        $insights = workflowInsights();

        return view('dashboard.automation.index', compact('stats', 'recentRuns', 'insights'));
    }

    /**
     * Lista de Workflows
     */
    public function workflows()
    {
        $definitions = WorkflowDefinition::active()->get();
        $runs = WorkflowRun::with('definition')->latest()->paginate(20);

        return view('dashboard.automation.workflows', compact('definitions', 'runs'));
    }

    /**
     * Detalhes de uma execução
     */
    public function showRun(WorkflowRun $run)
    {
        $run->load(['definition', 'steps', 'logs']);
        return view('dashboard.automation.workflow-show', compact('run'));
    }

    /**
     * Minhas Tarefas Inteligentes
     */
    public function tasks()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        
        $tasks = app(SmartTaskService::class)->getPendingForUser($user->id);
        return view('dashboard.automation.tasks', compact('tasks'));
    }

    /**
     * Concluir tarefa
     */
    public function completeTask(SmartTask $task)
    {
        app(SmartTaskService::class)->completeTask($task);
        return back()->with('success', 'Tarefa concluída com sucesso.');
    }

    /**
     * Aprovações Pendentes
     */
    public function approvals()
    {
        $approvals = ApprovalFlow::where('status', 'pending')->get();
        return view('dashboard.automation.approvals', compact('approvals'));
    }

    /**
     * Aprovar
     */
    public function approve(ApprovalFlow $flow, Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return back()->withErrors(['error' => 'Utilizador não autenticado.']);
        }
        
        app(ApprovalEngine::class)->approve($flow, $user->id, $request->note);
        return back()->with('success', 'Aprovação realizada.');
    }

    /**
     * Rejeitar
     */
    public function reject(ApprovalFlow $flow, Request $request)
    {
        $request->validate(['reason' => 'required']);
        
        $user = Auth::user();
        if (!$user) {
            return back()->withErrors(['error' => 'Utilizador não autenticado.']);
        }
        
        app(ApprovalEngine::class)->reject($flow, $user->id, $request->reason);
        return back()->with('success', 'Registo rejeitado.');
    }

    // ── AI-Powered Features (Groq Integration) ──────────────────────────

    /**
     * Analisa prioridade de tarefa com IA
     */
    public function aiAnalyzeTask(SmartTask $task)
    {
        $analysis = app(AIWorkflowAssistant::class)->analyzePriority($task);
        return response()->json(['success' => true, 'analysis' => $analysis]);
    }

    /**
     * Sugere decisão de aprovação com IA
     */
    public function aiSuggestApproval(ApprovalFlow $flow)
    {
        $suggestion = app(AIWorkflowAssistant::class)->suggestApprovalDecision($flow);
        return response()->json(['success' => true, 'suggestion' => $suggestion]);
    }

    /**
     * Prevê tempo de conclusão com IA
     */
    public function aiPredictCompletion(WorkflowRun $run)
    {
        $prediction = app(AIWorkflowAssistant::class)->predictCompletionTime($run);
        return response()->json(['success' => true, 'prediction' => $prediction]);
    }

    /**
     * Detecta anomalias com IA
     */
    public function aiAnomalies()
    {
        $anomalies = app(AIWorkflowAssistant::class)->detectAnomalies();
        return response()->json(['success' => true, 'anomalies' => $anomalies]);
    }

    /**
     * Chat com assistente de IA
     */
    public function aiChat(Request $request)
    {
        $request->validate(['message' => 'required|string|max:500']);

        $context = $this->buildAIContext();
        $prompt = "{$context}\n\nPergunta: {$request->message}\n\nResponde de forma concisa.";

        $response = app(\App\Services\AIService::class)->ask($prompt, 'groq');

        return response()->json(['success' => true, 'response' => $response]);
    }

    private function buildAIContext(): string
    {
        $stats = [
            'active' => WorkflowRun::where('status', 'running')->count(),
            'approvals' => ApprovalFlow::where('status', 'pending')->count(),
            'tasks' => SmartTask::where('status', 'pending')->count(),
        ];

        return "Assistente de workflows industriais.\nWorkflows ativos: {$stats['active']}\nAprovações: {$stats['approvals']}\nTarefas: {$stats['tasks']}";
    }
}
