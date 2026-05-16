<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Product;
use App\Models\Lot;
use App\Models\User;
use App\Models\Movement;
use Illuminate\Database\Eloquent\Factories\Factory;

class MovementFactory extends Factory
{
    public function definition(): array
    {
        $company = Company::factory()->create();
        
        return [
            'company_id' => $company->id,
            'product_id' => Product::factory()->create(['company_id' => $company->id])->id,
            'lot_id' => Lot::factory()->create(['company_id' => $company->id])->id,
            'type' => fake()->randomElement([Movement::TYPE_ENTRY, Movement::TYPE_EXIT]),
            'quantity' => fake()->randomFloat(2, 1, 100),
            'unit_price' => fake()->randomFloat(2, 10, 500),
            'total' => fake()->randomFloat(2, 10, 5000),
            'balance_after' => fake()->randomFloat(2, 0, 1000),
            'area' => fake()->randomElement(['Cozinha', 'Bar', 'Armazém']),
            'reference' => fake()->optional()->numerify('REF-####'),
            'user_id' => User::factory()->create(['company_id' => $company->id])->id,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
