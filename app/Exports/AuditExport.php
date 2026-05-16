<?php

namespace App\Exports;

use App\Models\Audit;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuditExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Audit::with(['actor', 'company'])->latest();

        // Aplicar filtros
        if (!empty($this->filters['company_id'])) {
            $query->where('company_id', $this->filters['company_id']);
        }

        if (!empty($this->filters['action'])) {
            $query->where('action', $this->filters['action']);
        }

        if (!empty($this->filters['user_id'])) {
            $query->where('actor_id', $this->filters['user_id']);
        }

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }

        if (!empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        return $query->limit(5000);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Data/Hora',
            'Empresa',
            'Usuário',
            'Ação',
            'IP',
            'User Agent',
            'Nota',
        ];
    }

    public function map($audit): array
    {
        return [
            $audit->id,
            $audit->created_at->format('d/m/Y H:i:s'),
            $audit->company?->name ?? 'N/A',
            $audit->actor?->name ?? 'Sistema',
            $audit->action,
            $audit->ip_address,
            $audit->user_agent,
            $audit->audit_note,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
