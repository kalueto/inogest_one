<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name'       => fake()->words(3, true),
            'category'   => fake()->randomElement(['Alimentar', 'Limpeza', 'Bebidas', 'Higiene', 'Outros']),
            'barcode'    => fake()->optional()->ean13(),
            'unit'       => fake()->randomElement(['kg', 'un', 'lt', 'cx', 'pct']),
            'unit_price' => fake()->randomFloat(2, 1, 500),
            'min_stock'  => fake()->randomFloat(2, 0, 50),
            'is_active'  => true,
        ];
    }

    /**
     * Produto inativo
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Produto com empresa específica
     */
    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $company->id,
        ]);
    }
}
