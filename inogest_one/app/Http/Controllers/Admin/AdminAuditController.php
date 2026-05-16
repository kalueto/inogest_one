<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AuditExport;

class AdminAuditController extends Controller
{
    /**
     * Dashboard de Auditoria
     */
    public function index(Request $request)
    {
        $query = Audit::with(['actor', 'company'])
            ->latest();

        // Filtro por empresa
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filtro por ação
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filtro por usuário
        if ($request->filled('user_id')) {
            $query->where('actor_id', $request->user_id);
        }

        // Filtro por período
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filtro por ações críticas
        if ($request->boolean('critical_only')) {
            $query->whereIn('action', [
                'dashboard_access',
                'reset_all',
                'reset_module',
                Audit::ACTION_DELETED,
                Audit::ACTION_CANCELLED,
            ]);
        }

        $audits = $query->paginate(50);

        // Dados para filtros
        $companies = Company::orderBy('name')->get();
        $users = User::where('role', 'super_admin')->orderBy('name')->get();
        $actions = Audit::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        // Estatísticas
        $stats = [
            'total' => Audit::count(),
            'today' => Audit::whereDate('created_at', today())->count(),
            'this_week' => Audit::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'critical' => Audit::whereIn('action', ['dashboard_access', 'reset_all', 'reset_module'])->count(),
        ];

        return view('admin.audit', compact('audits', 'companies', 'users', 'actions', 'stats'));
    }

    /**
     * Exportar auditoria em PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Audit::with(['actor', 'company'])->latest();

        // Aplicar mesmos filtros
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('actor_id', $request->user_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $audits = $query->limit(1000)->get();

        $pdf = Pdf::loadView('admin.audit-pdf', compact('audits'));
        
        return $pdf->download('auditoria-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Exportar auditoria em Excel
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new AuditExport($request->all()),
            'auditoria-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }
}
