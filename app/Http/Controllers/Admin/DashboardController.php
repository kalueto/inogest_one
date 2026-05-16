<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Movement;
use App\Models\Balance;
use App\Models\User;
use App\Models\PurchaseRequest;
use App\Models\PurchasePlan;
use App\Models\InternalRequest;
use App\Services\AuditService;
use App\Services\AlertService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard Super Admin com filtros por empresa e métricas globais
     */
    public function index(Request $request)
    {
        // Registrar auditoria de acesso
        $user = $request->user();
        $audit = AuditService::record(
            auditable: $user,
            action: 'dashboard_access',
            actor: $user,
            note: 'Super Admin acessou dashboard'
        );

        // Verificar acesso suspeito (fora do horário comercial)
        if ($audit && AlertService::isOutsideBusinessHours()) {
            AlertService::notifySuspiciousAccess($audit);
        }

        // Monitorar performance de queries
        $this->monitorQueryPerformance();

        $companies = Company::orderBy('name')->get();
        
        // Filtros
        $companyId = $request->get('company_id', session('selected_company_id'));
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->endOfMonth()->toDateString());
        $entityType = $request->get('entity_type', 'overview');

        // Se empresa selecionada, mostrar dados específicos
        if ($companyId) {
            $company = Company::find($companyId);
            
            // Cache de métricas
            $cacheKey = "dashboard:metrics:{$companyId}:{$startDate}:{$endDate}";
            $stats = Cache::remember($cacheKey, 300, function() use ($companyId, $startDate, $endDate) {
                return [
                    'total_invoices' => Invoice::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count(),
                    'total_products' => Product::where('company_id', $companyId)->count(),
                    'total_movements' => Movement::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count(),
                    'total_balance' => Balance::where('company_id', $companyId)
                        ->whereBetween('date', [$startDate, $endDate])
                        ->sum('final_balance'),
                    'purchase_requests' => PurchaseRequest::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count(),
                    'purchase_plans' => PurchasePlan::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count(),
                    'internal_requests' => InternalRequest::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count(),
                ];
            });

            // Dados por tipo de entidade
            $entities = $this->getEntitiesByType($entityType, $companyId, $startDate, $endDate);
        } else {
            // Visão global: agregados por empresa
            $cacheKey = "dashboard:global:{$startDate}:{$endDate}";
            $stats = Cache::remember($cacheKey, 300, function() use ($startDate, $endDate) {
                return [
                    'total_companies' => Company::count(),
                    'total_users' => User::count(),
                    'total_invoices' => Invoice::whereBetween('created_at', [$startDate, $endDate])->count(),
                    'total_products' => Product::count(),
                    'total_movements' => Movement::whereBetween('created_at', [$startDate, $endDate])->count(),
                    'purchase_requests' => PurchaseRequest::whereBetween('created_at', [$startDate, $endDate])->count(),
                    'purchase_plans' => PurchasePlan::whereBetween('created_at', [$startDate, $endDate])->count(),
                    'internal_requests' => InternalRequest::whereBetween('created_at', [$startDate, $endDate])->count(),
                    'pending_requests' => PurchaseRequest::where('status', 'pendente')->count(),
                    'validated_requests' => PurchaseRequest::where('status', 'validado')->count(),
                    'total_backups' => count(BackupService::listBackups()),
                ];
            });

            // Breakdown por empresa
            $entities = Company::withCount([
                'invoices' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'products',
                'users',
            ])->orderBy('name')->paginate(20);
        }

        return view('admin.dashboard', compact(
            'companies',
            'companyId',
            'startDate',
            'endDate',
            'entityType',
            'stats',
            'entities'
        ));
    }

    /**
     * Obter entidades por tipo
     */
    private function getEntitiesByType($type, $companyId, $startDate, $endDate)
    {
        switch ($type) {
            case 'overview':
                return [
                    'recent_invoices' => Invoice::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->with('supplier')
                        ->latest()
                        ->limit(5)
                        ->get(),
                    'recent_requests' => PurchaseRequest::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->with(['area', 'user'])
                        ->latest()
                        ->limit(5)
                        ->get(),
                    'recent_plans' => PurchasePlan::where('company_id', $companyId)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->with('user')
                        ->latest()
                        ->limit(5)
                        ->get(),
                ];

            case 'invoices':
                return Invoice::where('company_id', $companyId)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->with('supplier')
                    ->latest()
                    ->paginate(20);

            case 'products':
                return Product::where('company_id', $companyId)
                    ->withSum('lots', 'current_quantity')
                    ->orderBy('name')
                    ->paginate(20);

            case 'movements':
                return Movement::where('company_id', $companyId)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->with(['product', 'user'])
                    ->latest()
                    ->paginate(20);

            case 'purchase_requests':
                return PurchaseRequest::where('company_id', $companyId)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->with(['area', 'user'])
                    ->latest()
                    ->paginate(20);

            case 'purchase_plans':
                return PurchasePlan::where('company_id', $companyId)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->with('user')
                    ->latest()
                    ->paginate(20);

            default:
                return collect();
        }
    }

    /**
     * Monitorar performance de queries
     */
    private function monitorQueryPerformance(): void
    {
        DB::listen(function ($query) {
            $threshold = 1000; // 1 segundo
            
            if ($query->time > $threshold) {
                AlertService::notifyPerformanceSpike([
                    'query' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time,
                    'threshold' => $threshold,
                ]);
            }
        });
    }

    /**
     * Invalidar cache de métricas
     */
    public static function invalidateCache(?string $companyId = null): void
    {
        if ($companyId) {
            // Invalidar cache específico da empresa (todas as datas)
            $pattern = "dashboard:metrics:{$companyId}:*";
            
            // Para array driver, limpar manualmente
            if (config('cache.default') === 'array') {
                Cache::flush();
            } else {
                // Para Redis/outros, usar tags ou flush completo
                Cache::flush();
            }
        } else {
            // Invalidar cache global
            Cache::flush();
        }
    }
}
