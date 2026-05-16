<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create a guarded super admin account.
        // If DB still requires company_id NOT NULL, attach to a fallback company.
        $companyId = null;
        if (Schema::hasTable('companies')) {
            $company = Company::first();
            if (!$company) {
                $company = Company::create(['name' => 'Platform', 'slug' => 'platform']);
            }
            $companyId = $company->id;
        }

        try {
            User::updateOrCreate(
                ['email' => 'superadmin@inogest.com'],
                [
                    'name' => 'Super Admin',
                    'company_id' => null,
                    'role' => 'super_admin',
                    'password' => Hash::make(env('SUPERADMIN_PASSWORD', 'SuperAdmin123!')),
                ]
            );
        } catch (QueryException $e) {
            // Fallback when company_id NOT NULL constraint exists
            User::updateOrCreate(
                ['email' => 'superadmin@inogest.com'],
                [
                    'name' => 'Super Admin',
                    'company_id' => $companyId,
                    'role' => 'super_admin',
                    'password' => Hash::make(env('SUPERADMIN_PASSWORD', 'SuperAdmin123!')),
                ]
            );
        }
    }
}
