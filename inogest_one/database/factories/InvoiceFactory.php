<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        $company = Company::factory()->create();
        
        return [
            'company_id' => $company->id,
            'supplier_id' => Supplier::factory()->create(['company_id' => $company->id])->id,
            'invoice_number' => fake()->unique()->numerify('INV-####'),
            'issue_date' => fake()->date(),
            'purchase_date' => fake()->date(),
            'total_amount' => fake()->randomFloat(2, 100, 10000),
            'status' => 'DRAFT',
            'notes' => fake()->optional()->sentence(),
            'created_by' => User::factory()->create(['company_id' => $company->id])->id,
        ];
    }
}
