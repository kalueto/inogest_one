<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\ProductYield;
use App\Models\ProductYieldBase;
use Illuminate\Support\Str;

class CopyProductYieldsToCompaniesSeeder extends Seeder
{
    public function run(): void
    {
        $companies    = Company::all();
        $baseProducts = ProductYieldBase::where('is_active', true)->get();

        if ($companies->isEmpty()) {
            $this->command->warn('⚠️  Nenhuma empresa encontrada. Execute este seeder após criar empresas.');
            return;
        }

        $inserted = 0;

        foreach ($companies as $company) {
            foreach ($baseProducts as $base) {
                ProductYield::updateOrCreate(
                    [
                        'company_id'   => $company->id,
                        'product_name' => $base->product_name,
                    ],
                    [
                        'id'                => (string) Str::uuid(),
                        'base_id'           => $base->id,
                        'product_name_dosed'=> $base->product_name_dosed,
                        'category'          => $base->category,
                        'family'            => $base->family,
                        'yield_percentage'  => $base->default_yield,
                        'portion_grams'     => $base->default_portion_grams,
                        'waste_percentage'  => $base->default_waste_percentage,
                        'unit'              => $base->unit,
                        'is_custom'         => false,
                        'is_active'         => true,
                    ]
                );
                $inserted++;
            }
        }

        $this->command->info("✅ CopyProductYieldsToCompanies: {$inserted} registos inseridos/actualizados ({$companies->count()} empresas × {$baseProducts->count()} produtos).");
    }
}
