<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateTenantPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tenants')->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'OKAL SOLUTIONS',
                'plan_name' => 'BASIC',
                'plan_item_limit' => 20,
            ]
        );
    }
}
