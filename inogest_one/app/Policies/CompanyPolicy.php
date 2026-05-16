<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Company;

class CompanyPolicy
{
    public function view(User $actor, Company $company): bool
    {
        if ($actor->isSuperAdmin()) return true;
        return $actor->company_id === $company->id;
    }

    public function create(User $actor): bool
    {
        return $actor->isSuperAdmin();
    }

    public function update(User $actor, Company $company): bool
    {
        return $actor->isSuperAdmin() || ($actor->company_id === $company->id && $actor->isAdmin());
    }
}
