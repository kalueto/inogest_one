<?php

namespace Database\Factories;

use App\Models\AreaInventory;
use App\Models\Company;
use App\Models\Area;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class AreaInventoryFactory extends Factory
{
    protected $model = AreaInventory::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'area_id' => Area::factory(),
            'product_id' => Product::factory(),
            'quantity' => $this->faker->randomFloat(3, 0, 100),
            'unit' => $this->faker->randomElement(['kg', 'g', 'l', 'ml', 'un']),
            'average_cost' => $this->faker->randomFloat(2, 1, 50),
        ];
    }

    public function forArea(Area $area): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $area->company_id,
            'area_id' => $area->id,
        ]);
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $product->company_id,
            'product_id' => $product->id,
            'unit' => $product->unit,
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->randomFloat(3, 0, 5),
        ]);
    }
}
