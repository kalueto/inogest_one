<?php

namespace Database\Factories;

use App\Models\Lot;
use App\Models\Company;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lot>
 */
class LotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = Company::factory()->create();
        $initialQty = fake()->numberBetween(50, 500);
        
        return [
            'company_id' => $company->id,
            'invoice_id' => Invoice::factory()->create(['company_id' => $company->id])->id,
            'product_id' => Product::factory()->create(['company_id' => $company->id])->id,
            'internal_code' => 'LOT-' . strtoupper(fake()->bothify('???-###')),
            'initial_quantity' => $initialQty,
            'current_quantity' => $initialQty,
            'unit_cost' => fake()->randomFloat(2, 10, 500),
            'expiration_date' => fake()->optional()->dateTimeBetween('now', '+2 years'),
        ];
    }

    /**
     * Lote com quantidade específica
     */
    public function withQuantity(int $quantity): static
    {
        return $this->state(fn (array $attributes) => [
            'initial_quantity' => $quantity,
            'current_quantity' => $quantity,
        ]);
    }

    /**
     * Lote parcialmente consumido
     */
    public function partiallyConsumed(): static
    {
        return $this->state(function (array $attributes) {
            $initial = $attributes['initial_quantity'];
            $current = fake()->numberBetween(1, $initial - 1);
            
            return [
                'current_quantity' => $current,
            ];
        });
    }

    /**
     * Lote esgotado
     */
    public function depleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_quantity' => 0,
        ]);
    }
}
