<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanySubscription;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Dashboard de Subscrições e Faturação SaaS
     */
    public function index(Request $request)
    {
        $query = CompanySubscription::with('company')
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $subscriptions = $query->paginate(20);
        $companies = Company::orderBy('name')->get();

        // Estatísticas Financeiras
        $stats = [
            'total_revenue' => CompanySubscription::where('status', 'active')->sum('amount'),
            'active_subscriptions' => CompanySubscription::where('status', 'active')->count(),
            'pending_payments' => CompanySubscription::where('status', 'pending')->count(),
            'expired_plans' => CompanySubscription::where('status', 'expired')->count(),
        ];

        return view('admin.plans.index', compact('subscriptions', 'companies', 'stats'));
    }

    /**
     * Ver detalhes de uma fatura/subscrição específica
     */
    public function show(CompanySubscription $plan)
    {
        $plan->load('company');
        return view('admin.plans.show', compact('plan'));
    }

    /**
     * Forçar aprovação/pagamento de um plano
     */
    public function forceApprove(CompanySubscription $plan)
    {
        $plan->update(['status' => 'active']);
        return redirect()->back()->with('success', 'Pagamento aprovado e plano ativado com sucesso.');
    }

    /**
     * Cancelar ou suspender plano
     */
    public function destroy(CompanySubscription $plan)
    {
        $plan->update(['status' => 'canceled']);
        return redirect()->back()->with('success', 'Subscrição cancelada com sucesso.');
    }
}
