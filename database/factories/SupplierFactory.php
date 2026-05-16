<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'nif' => fake()->numerify('##########'),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'bank_name' => fake()->randomElement(['BFA', 'BAI', 'BIC', 'Millennium Atlântico']),
            'agency' => fake()->numerify('####'),
            'account' => fake()->numerify('##########'),
            'account_digit' => fake()->numerify('##'),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
