<?php

namespace App\Exports;

use App\Models\BillOfMaterials;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BomExport implements FromCollection, WithHeadings, WithMapping
{
    protected $companyId;

    public function __construct(string $companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection()
    {
        return BillOfMaterials::where('company_id', $this->companyId)
            ->with('items')
            ->active()
            ->get()
            ->flatMap(function ($bom) {
                return $bom->items->map(function ($item) use ($bom) {
                    return [
                        'bom' => $bom,
                        'item' => $item,
                    ];
                });
            });
    }

    public function headings(): array
    {
        return [
            'Nome da Receita',
            'Categoria',
            'Porções',
            'Ingrediente',
            'Quantidade',
            'Peso Bruto',
            'Peso Líquido',
            'Unidade',
            'FC',
            'Preço Unitário',
            'Custo Total',
            'Desperdício %',
            'Rendimento %',
        ];
    }

    public function map($row): array
    {
        return [
            $row['bom']->name,
            $row['bom']->category,
            $row['bom']->portion_quantity,
            $row['item']->product_name,
            $row['item']->quantity_used,
            $row['item']->gross_weight,
            $row['item']->net_weight,
            $row['item']->unit,
            $row['item']->fc,
            $row['item']->unit_price,
            $row['item']->total_cost,
            $row['item']->waste_percentage,
            $row['item']->yield_percentage,
        ];
    }
}
