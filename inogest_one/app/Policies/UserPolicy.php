<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $actor, User $model): bool
    {
        if ($actor->isSuperAdmin()) return true;
        return $actor->company_id === $model->company_id;
    }

    public function create(User $actor): bool
    {
        if ($actor->isSuperAdmin()) return true;
        return $actor->isAdmin();
    }

    public function update(User $actor, User $model): bool
    {
        if ($actor->isSuperAdmin()) return true;
        return $actor->company_id === $model->company_id && $actor->isAdmin();
    }

    public function delete(User $actor, User $model): bool
    {
        if ($actor->isSuperAdmin()) return true;
        return $actor->company_id === $model->company_id && $actor->isAdmin();
    }
}
