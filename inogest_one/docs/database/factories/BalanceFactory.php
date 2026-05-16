<?php

namespace Database\Factories;

use App\Models\Balance;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Balance>
 */
class BalanceFactory extends Factory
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
            'created_by' => \App\Models\User::factory(),
            'date' => fake()->date(),
            'initial_balance' => fake()->randomFloat(2, 0, 10000),
            'final_balance' => fake()->randomFloat(2, 0, 10000),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
