<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompanyService
{
    /**
     * Create a company and its initial admin inside a transaction.
     * Returns ['company' => Company, 'admin' => User]
     */
    public function createCompanyWithAdmin(array $companyData, array $adminData): array
    {
        return DB::transaction(function () use ($companyData, $adminData) {
            /** @var Company $company */
            $company = Company::create($companyData);

            $adminPayload = array_merge($adminData, [
                'company_id' => $company->id,
                'role'       => 'admin',
                'password'   => Hash::make($adminData['password'] ?? 'ChangeMe123!'),
            ]);

            $admin = User::create($adminPayload);

            return ['company' => $company, 'admin' => $admin];
        });
    }
}
