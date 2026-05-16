<?php

namespace App\Services;

use App\Models\AreaInventory;
use App\Models\VitrineInventory;
use App\Models\BillOfMaterials;
use Illuminate\Support\Facades\DB;

class VitrineTransferService
{
    public function transferToVitrine(
        string $companyId,
        string $areaId,
        string $productId,
        float $quantity,
        ?float $salePrice = null
    ): array {
        return DB::transaction(function () use ($companyId, $areaId, $productId, $quantity, $salePrice) {
            $areaInventory = AreaInventory::where('company_id', $companyId)
                ->where('area_id', $areaId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$areaInventory || !$areaInventory->hasStock($quantity)) {
                throw new \Exception("Estoque insuficiente na área de produção");
            }

            $areaInventory->removeStock($quantity);

            $vitrineInventory = VitrineInventory::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'area_id' => $areaId,
                    'product_id' => $productId,
                ],
                [
                    'quantity' => 0,
                    'unit' => $areaInventory->unit,
                    'average_cost' => 0,
                    'sale_price' => $salePrice,
                ]
            );

            $vitrineInventory->addStock($quantity, $areaInventory->average_cost);

            if ($salePrice) {
                $vitrineInventory->sale_price = $salePrice;
                $vitrineInventory->save();
            }

            return [
                'success' => true,
                'area_inventory' => $areaInventory->fresh(),
                'vitrine_inventory' => $vitrineInventory->fresh(),
            ];
        });
    }

    public function recordSale(
        string $companyId,
        string $areaId,
        string $productId,
        float $quantity,
        float $salePrice,
        bool $deductIngredients = true
    ): array {
        return DB::transaction(function () use ($companyId, $areaId, $productId, $quantity, $salePrice, $deductIngredients) {
            $vitrineInventory = VitrineInventory::where('company_id', $companyId)
                ->where('area_id', $areaId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$vitrineInventory || !$vitrineInventory->hasStock($quantity)) {
                throw new \Exception("Estoque insuficiente na vitrine");
            }

            $vitrineInventory->recordSale($quantity, $salePrice);

            $deductedIngredients = [];

            if ($deductIngredients) {
                $bom = BillOfMaterials::where('company_id', $companyId)
                    ->where('product_id', $productId)
                    ->first();

                $ingredients = $bom ? $bom->getIngredientsForStockDeduction() : [];

                foreach ($ingredients as $ingredient) {
                    $ingredientQuantity = $ingredient['quantity_used'] * $quantity;

                    $areaInventory = AreaInventory::where('company_id', $companyId)
                        ->where('area_id', $areaId)
                        ->where('product_id', $ingredient['product_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$areaInventory || !$areaInventory->hasStock($ingredientQuantity)) {
                        throw new \Exception("Estoque insuficiente do ingrediente {$ingredient['product_name']} para concluir a venda");
                    }

                    $areaInventory->removeStock($ingredientQuantity);
                    $deductedIngredients[] = [
                        'product_id' => $ingredient['product_id'],
                        'quantity' => $ingredientQuantity,
                    ];
                }
            }

            return [
                'success' => true,
                'vitrine_inventory' => $vitrineInventory->fresh(),
                'deducted_ingredients' => $deductedIngredients,
            ];
        });
    }

    public function bulkTransferToVitrine(string $companyId, string $areaId, array $products): array
    {
        $results = [];
        
        foreach ($products as $product) {
            try {
                $results[] = $this->transferToVitrine(
                    $companyId,
                    $areaId,
                    $product['product_id'],
                    $product['quantity'],
                    $product['sale_price'] ?? null
                );
            } catch (\Exception $e) {
                $results[] = [
                    'success' => false,
                    'product_id' => $product['product_id'],
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
