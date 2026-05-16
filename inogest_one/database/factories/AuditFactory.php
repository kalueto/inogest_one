<?php

namespace Database\Factories;

use App\Models\Audit;
use App\Models\Balance;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Audit>
 */
class AuditFactory extends Factory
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
            'auditable_type' => Balance::class,
            'auditable_id' => fake()->uuid(),
            'action' => fake()->randomElement([
                Audit::ACTION_CREATED,
                Audit::ACTION_UPDATED,
                Audit::ACTION_APPROVED,
            ]),
            'actor_id' => User::factory(),
            'actor_role' => fake()->randomElement(['admin', 'manager', 'user']),
            'before' => null,
            'after' => ['test' => 'data'],
            'audit_note' => fake()->optional()->sentence(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }

    /**
     * Audit com before e after
     */
    public function withChanges(): static
    {
        return $this->state(fn (array $attributes) => [
            'before' => ['value' => 100],
            'after' => ['value' => 200],
        ]);
    }

    /**
     * Audit global (sem company_id)
     */
    public function global(): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => null,
            'audit_note' => 'Operação global do sistema',
        ]);
    }
}
