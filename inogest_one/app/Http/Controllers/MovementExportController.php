<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Exports\MovementExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MovementExportController extends Controller
{
    /**
     * Exportar para Excel
     */
    public function excel(Request $request)
    {
        // Apenas admin, gestor e super_admin podem exportar
        if (!in_array(auth()->user()->role, ['admin', 'gestor', 'manager', 'super_admin'])) {
            abort(403, 'Sem permissão para exportar relatórios.');
        }

        $filters = $request->only(['type', 'product_id', 'date_from', 'date_to']);
        $filename = 'movimentos_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new MovementExport($filters), $filename);
    }

    /**
     * Exportar para PDF
     */
    public function pdf(Request $request)
    {
        // Apenas admin, gestor e super_admin podem exportar
        if (!in_array(auth()->user()->role, ['admin', 'gestor', 'manager', 'super_admin'])) {
            abort(403, 'Sem permissão para exportar relatórios.');
        }

        $query = Movement::with(['product', 'user']);

        if ($request->type) $query->where('type', $request->type);
        if ($request->product_id) $query->where('product_id', $request->product_id);
        if ($request->date_from) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->date_to) $query->whereDate('created_at', '<=', $request->date_to);

        $movements = $query->orderBy('created_at', 'desc')->get();
        $totalFinancialValue = $movements->sum('total');
        
        $data = [
            'movements' => $movements,
            'filters'   => $request->all(),
            'date'      => now()->format('d/m/Y H:i'),
            'company'   => auth()->user()->company->name ?? 'Inogest-One',
            'totalFinancialValue' => $totalFinancialValue,
        ];

        $pdf = Pdf::loadView('movements.exports.pdf', $data);
        $filename = 'movimentos_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }
}
