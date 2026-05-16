<?php

namespace Database\Factories;

use App\Models\InternalRequestItem;
use App\Models\InternalRequest;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InternalRequestItem>
 */
class InternalRequestItemFactory extends Factory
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
            'internal_request_id' => InternalRequest::factory(),
            'product_id' => Product::factory(),
            'quantity_requested' => fake()->numberBetween(1, 100),
            'quantity_approved' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Estado: Aprovado
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity_approved' => $attributes['quantity_requested'],
        ]);
    }
}
