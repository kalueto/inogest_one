<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Stock::with('product');

        if (!empty($this->filters['search'])) {
            $query->whereHas('product', function ($q) {
                $q->where('name', 'like', "%{$this->filters['search']}%");
            });
        }

        if (!empty($this->filters['status'])) {
            if ($this->filters['status'] === 'out_of_stock') {
                $query->where('quantity', '<=', 0);
            } elseif ($this->filters['status'] === 'low_stock') {
                $query->whereHas('product', function ($q) {
                    $q->whereRaw('stock.quantity <= products.min_stock');
                });
            } elseif ($this->filters['status'] === 'in_stock') {
                $query->where('quantity', '>', 0);
            }
        }

        return $query->orderBy('quantity', 'asc');
    }

    public function headings(): array
    {
        return [
            'Produto',
            'Categoria',
            'Quantidade',
            'Unidade',
            'Preço Unitário (KZ)',
            'Valor Total (KZ)',
            'Status',
        ];
    }

    public function map($stock): array
    {
        $product = $stock->product;
        $quantity = $stock->quantity;
        $unitPrice = $stock->unit_price;
        $totalValue = $quantity * $unitPrice;

        // Determinar status
        if ($quantity <= 0) {
            $status = 'Sem Stock';
        } elseif ($quantity <= ($product->min_stock ?? 10)) {
            $status = 'Stock Baixo';
        } else {
            $status = 'Em Stock';
        }

        return [
            $product->name,
            $product->category ?? 'Sem categoria',
            number_format($quantity, 2, ',', '.'),
            $product->unit ?? 'Un',
            number_format($unitPrice, 2, ',', '.'),
            number_format($totalValue, 2, ',', '.'),
            $status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E293B']],
            ],
        ];
    }
}
