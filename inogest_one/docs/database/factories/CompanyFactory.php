<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'id' => fake()->uuid(),
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(),
            'nif' => fake()->unique()->numerify('#########'),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'plan' => fake()->randomElement(['base', 'medio', 'master']),
            'status' => fake()->randomElement(['active', 'trial', 'suspended']),
        ];
    }
}
