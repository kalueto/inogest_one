<?php

namespace Database\Factories;

use App\Models\BillOfMaterials;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class BillOfMaterialsFactory extends Factory
{
    protected $model = BillOfMaterials::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'product_id' => Product::factory(),
            'category' => $this->faker->randomElement(['Sopas', 'Grelhados', 'Massas', 'Saladas']),
            'ingredients' => [],
            'total_cost' => 0,
            'sale_price' => $this->faker->randomFloat(2, 10, 50),
            'margin_percentage' => 0,
        ];
    }

    public function withIngredients(array $ingredients): static
    {
        return $this->state(function (array $attributes) use ($ingredients) {
            $totalCost = array_sum(array_column($ingredients, 'cost'));
            $salePrice = $attributes['sale_price'] ?? 20;
            $margin = $salePrice > 0 ? (($salePrice - $totalCost) / $salePrice) * 100 : 0;

            return [
                'ingredients' => $ingredients,
                'total_cost' => $totalCost,
                'margin_percentage' => round($margin, 2),
            ];
        });
    }
}
