<?php

namespace App\Imports;

use App\Models\BillOfMaterials;
use App\Models\BomItem;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Throwable;

class BomImport implements 
    ToCollection, 
    WithHeadingRow, 
    WithValidation, 
    SkipsOnError,
    SkipsOnFailure,
    WithBatchInserts,
    WithChunkReading
{
    protected string $companyId;
    protected string $userId;
    protected ?string $areaId;
    protected array $errors = [];
    protected int $imported = 0;
    protected int $skipped = 0;

    public function __construct(string $companyId, string $userId, ?string $areaId = null)
    {
        $this->companyId = $companyId;
        $this->userId = $userId;
        $this->areaId = $areaId;
    }

    public function collection(Collection $rows)
    {
        // Limpar cabeçalhos (remover espaços e converter para minúsculas internamente)
        $grouped = $rows->groupBy(function($row) {
            return trim($row['nome_do_prato'] ?? $row['nome_do_produto'] ?? '');
        });
        
        $grouped = $grouped->filter(fn($items, $key) => !empty($key));

        if ($grouped->isEmpty()) {
            $this->errors[] = "Nenhuma receita encontrada. Verifique se a coluna 'nome_do_prato' está presente e preenchida.";
            return;
        }
        
        DB::transaction(function () use ($grouped) {
            foreach ($grouped as $prateName => $items) {
                try {
                    $this->importBom($prateName, $items);
                    $this->imported++;
                } catch (\Exception $e) {
                    $this->errors[] = "Erro em '{$prateName}': {$e->getMessage()}";
                    $this->skipped++;
                    Log::error("BOM Import Error: {$prateName}", ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                }
            }
        });
    }

    protected function importBom(string $prateName, Collection $items): void
    {
        $firstRow = $items->first();
        
        $existing = BillOfMaterials::where('company_id', $this->companyId)
            ->where('name', $prateName)
            ->first();
        
        if ($existing) {
            throw new \Exception("Ficha técnica já existe");
        }
        
        $bom = BillOfMaterials::create([
            'company_id' => $this->companyId,
            'created_by' => $this->userId,
            'area_id' => $this->areaId,
            'name' => $prateName,
            'category' => $this->normalizeCategory($firstRow['categoria'] ?? 'Outros'),
            'portion_quantity' => $firstRow['porcoes'] ?? 1,
            'selling_price' => $this->parseDecimal($firstRow['preco_venda'] ?? 0),
            'preparation_method' => $firstRow['modo_preparo'] ?? null,
            'recipe_date' => now(),
            'version' => 1,
            'is_active' => true,
        ]);
        
        foreach ($items as $index => $item) {
            $ingredientName = trim($item['ingrediente'] ?? $item['item'] ?? '');
            if (empty($ingredientName)) continue;

            $product = $this->findProduct($ingredientName);
            
            BomItem::create([
                'company_id' => $this->companyId,
                'bom_id' => $bom->id,
                'product_id' => $product?->id,
                'product_name' => $ingredientName,
                'quantity_used' => $this->parseDecimal($item['quantidade'] ?? 0),
                'gross_weight' => $this->parseDecimal($item['peso_bruto'] ?? $item['quantidade'] ?? 0),
                'net_weight' => $this->parseDecimal($item['peso_liquido'] ?? $item['quantidade'] ?? 0),
                'unit' => $this->normalizeUnit($item['unidade'] ?? 'un'),
                'unit_price' => $this->parseDecimal($item['preco_unitario'] ?? $product?->unit_price ?? 0),
                'sort_order' => $index,
            ]);
        }
        
        $bom->recalculateTotalCost();
    }

    protected function findProduct(string $ingredientName): ?Product
    {
        return Product::where('company_id', $this->companyId)
            ->where(function ($query) use ($ingredientName) {
                $query->where('name', 'LIKE', "%{$ingredientName}%")
                      ->orWhere('name', 'LIKE', "%" . $this->removeDiacritics($ingredientName) . "%");
            })
            ->first();
    }

    protected function normalizeCategory(string $category): string
    {
        $map = [
            'sopa' => 'Sopas',
            'sopas' => 'Sopas',
            'grelhado' => 'Grelhados',
            'grelhados' => 'Grelhados',
            'peixe' => 'Peixes e Mariscos',
            'peixes' => 'Peixes e Mariscos',
            'marisco' => 'Peixes e Mariscos',
            'hamburguer' => 'Hambúrgueres e Sandes',
            'hamburgueres' => 'Hambúrgueres e Sandes',
            'sandes' => 'Hambúrgueres e Sandes',
            'ovo' => 'Ovos e Omeletes',
            'ovos' => 'Ovos e Omeletes',
            'omelete' => 'Ovos e Omeletes',
            'espetada' => 'Espetadas',
            'espetadas' => 'Espetadas',
            'petisco' => 'Petiscos',
            'petiscos' => 'Petiscos',
            'frigideira' => 'Pratos de Frigideira',
        ];
        
        $normalized = strtolower(trim($category));
        return $map[$normalized] ?? 'Outros';
    }

    protected function normalizeUnit(string $unit): string
    {
        $map = [
            'g' => 'g',
            'gr' => 'g',
            'grama' => 'g',
            'gramas' => 'g',
            'kg' => 'kg',
            'kilo' => 'kg',
            'quilograma' => 'kg',
            'l' => 'l',
            'litro' => 'l',
            'litros' => 'l',
            'ml' => 'ml',
            'mililitro' => 'ml',
            'mililitros' => 'ml',
            'un' => 'un',
            'unidade' => 'un',
            'unidades' => 'un',
            'und' => 'un',
        ];
        
        $normalized = strtolower(trim($unit));
        return $map[$normalized] ?? 'un';
    }

    protected function parseDecimal($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        
        $cleaned = str_replace([' ', ','], ['', '.'], trim($value));
        return (float) $cleaned;
    }

    protected function removeDiacritics(string $string): string
    {
        $diacritics = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
            'é' => 'e', 'ê' => 'e',
            'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ];
        
        return strtr(strtolower($string), $diacritics);
    }

    public function rules(): array
    {
        return [
            'nome_do_prato' => 'required|string|max:255',
            'categoria' => 'nullable|string',
            'porcoes' => 'nullable|numeric|min:1',
            'ingrediente' => 'required|string',
            'quantidade' => 'required|numeric|min:0',
            'unidade' => 'required|string',
            'preco_unitario' => 'nullable|numeric|min:0',
            'preco_venda' => 'nullable|numeric|min:0',
        ];
    }

    public function onError(Throwable $e)
    {
        $this->errors[] = $e->getMessage();
    }

    public function onFailure(...$failures)
    {
        foreach ($failures as $failure) {
            $this->errors[] = "Linha {$failure->row()}: " . implode(', ', $failure->errors());
        }
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getImported(): int
    {
        return $this->imported;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }
}
