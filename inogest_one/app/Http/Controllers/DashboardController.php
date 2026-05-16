<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private \App\Services\Dashboard\DashboardManager $dashboardManager,
        private DashboardService $dashboardService
    ) {}

    /**
     * Dashboard Inteligente e Contextual.
     * Resolve a experiência baseada no Perfil Operacional.
     */
    public function index(Request $request)
    {
        $context = $this->dashboardManager->resolve();

        return view('dashboard.base', [
            'profileView'        => $context['view'],
            'widgets'            => $context['widgets'],
            'kpis'               => $context['kpis'],
            'shortcuts'          => $context['shortcuts'],
            'dashboardData'      => $context['data'],
            'profileSlug'        => $context['profile'],
            'operationalProfile' => $context['operationalProfile'],
        ]);
    }

    public function overview(Request $request)
    {
        $companyId = session('selected_company_id') ?? Auth::user()->company_id;
        $areaId = $request->query('area_id');

        $metrics = $this->dashboardService->getOverviewMetrics($companyId, $areaId);

        return response()->json($metrics);
    }

    public function inventoryByArea(Request $request)
    {
        $companyId = session('selected_company_id') ?? Auth::user()->company_id;

        $data = $this->dashboardService->getInventoryByArea($companyId);

        return response()->json($data);
    }

    public function movementsTrend(Request $request)
    {
        $validated = $request->validate([
            'days' => 'integer|min:1|max:90',
        ]);

        $companyId = session('selected_company_id') ?? Auth::user()->company_id;
        $days = $validated['days'] ?? 7;

        $data = $this->dashboardService->getMovementsTrend($companyId, $days);

        return response()->json($data);
    }

    public function stockAlerts(Request $request)
    {
        $companyId = session('selected_company_id') ?? Auth::user()->company_id;

        $alerts = $this->dashboardService->getStockAlerts($companyId);

        return response()->json($alerts);
    }
}
