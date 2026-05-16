<?php

namespace App\Exports;

use App\Models\Balance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BalanceExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        protected ?string $startDate = null,
        protected ?string $endDate   = null,
    ) {}

    public function query()
    {
        return Balance::byPeriod($this->startDate, $this->endDate)->orderByDesc('date');
    }

    public function headings(): array
    {
        return ['Data', 'Saldo Inicial (KZ)', 'Valor Transferido (KZ)', 'Total Compras (KZ)', 'Saldo Final (KZ)', 'Comprovativo', 'Aprovado Por', 'Descrição'];
    }

    public function map($balance): array
    {
        return [
            $balance->date->format('d/m/Y'),
            number_format($balance->initial_balance,    2, ',', '.'),
            number_format($balance->transferred_amount, 2, ',', '.'),
            number_format($balance->total_purchases,    2, ',', '.'),
            number_format($balance->final_balance,      2, ',', '.'),
            $balance->voucher_number ?? 'N/A',
            $balance->approved_by    ?? 'N/A',
            $balance->description    ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
