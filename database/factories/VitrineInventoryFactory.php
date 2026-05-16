<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class VitrineInventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'area_id' => Area::factory(),
            'product_id' => Product::factory(),
            'quantity' => $this->faker->randomFloat(3, 10, 100),
            'unit' => $this->faker->randomElement(['kg', 'l', 'un']),
            'average_cost' => $this->faker->randomFloat(2, 5, 50),
            'sale_price' => $this->faker->randomFloat(2, 10, 100),
            'sales_count' => 0,
            'total_sales_amount' => 0,
            'last_sale_at' => null,
        ];
    }

    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $company->id,
        ]);
    }

    public function forArea(Area $area): static
    {
        return $this->state(fn (array $attributes) => [
            'area_id' => $area->id,
        ]);
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $product->id,
        ]);
    }

    public function withSales(): static
    {
        return $this->state(fn (array $attributes) => [
            'sales_count' => $this->faker->numberBetween(5, 50),
            'total_sales_amount' => $this->faker->randomFloat(2, 100, 5000),
            'last_sale_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->randomFloat(3, 0.1, 3),
        ]);
    }
}
