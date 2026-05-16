<?php

namespace Database\Factories;

use App\Models\InternalRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InternalRequest>
 */
class InternalRequestFactory extends Factory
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
            'requested_by' => User::factory(),
            'department' => fake()->randomElement(['Produção', 'Cozinha', 'Bar', 'Limpeza', 'Manutenção']),
            'status' => 'pending',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Estado: Aprovado
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Estado: Rejeitado
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Estado: Entregue
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'approved_by' => User::factory(),
            'approved_at' => now()->subDay(),
            'delivered_at' => now(),
        ]);
    }
}
