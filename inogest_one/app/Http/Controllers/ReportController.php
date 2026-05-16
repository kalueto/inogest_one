<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct(
        private ReportService $reportService
    ) {}

    public function inventory(Request $request)
    {
        $this->resolveCompanyId($request);
        $companyId = app('current_company_id');

        $validated = $request->validate([
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $areaId = $validated['area_id'] ?? null;
        $report = $this->reportService->generateInventoryReport($companyId, $areaId);

        return response()->json($report);
    }

    public function movements(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'nullable|in:entry,exit,adjustment',
        ]);

        $this->resolveCompanyId($request);
        $companyId = app('current_company_id');

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->endOfDay();
        $type = $validated['type'] ?? null;

        $report = $this->reportService->generateMovementsReport(
            $companyId,
            $startDate,
            $endDate,
            $type
        );

        return response()->json($report);
    }

    public function sales(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $this->resolveCompanyId($request);
        $companyId = app('current_company_id');

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->endOfDay();
        $areaId = $validated['area_id'] ?? null;

        $report = $this->reportService->generateSalesReport(
            $companyId,
            $startDate,
            $endDate,
            $areaId
        );

        return response()->json($report);
    }

    public function lowStock(Request $request)
    {
        $validated = $request->validate([
            'threshold' => 'nullable|numeric|min:0',
        ]);

        $this->resolveCompanyId($request);
        $companyId = app('current_company_id');

        $threshold = $validated['threshold'] ?? 10;

        $report = $this->reportService->generateLowStockReport($companyId, $threshold);

        return response()->json($report);
    }
}
