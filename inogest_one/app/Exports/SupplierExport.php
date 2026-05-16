<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SupplierExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function query()
    {
        return Supplier::query()->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'Nome',
            'NIF',
            'E-mail',
            'Telefone',
            'Endereço',
            'Cidade',
            'País',
        ];
    }

    public function map($supplier): array
    {
        return [
            $supplier->name,
            $supplier->nif,
            $supplier->email,
            $supplier->phone,
            $supplier->address,
            $supplier->city,
            $supplier->country,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E293B']]],
        ];
    }
}
