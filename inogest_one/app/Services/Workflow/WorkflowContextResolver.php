<?php

namespace App\Services\Workflow;

use Illuminate\Support\Facades\Auth;
use App\Models\Company;
use App\Models\User;

class WorkflowContextResolver
{
    /**
     * Resolve current execution context
     */
    public function resolve(array $additionalData = []): array
    {
        $user = Auth::user();
        $companyId = app()->bound('current_company_id') ? app('current_company_id') : $user?->company_id;

        return array_merge([
            'company_id' => $companyId,
            'user_id'    => $user?->id,
            'timestamp'  => now()->toIso8601String(),
            'environment' => app()->environment(),
            'ip'          => request()->ip(),
        ], $additionalData);
    }

    /**
     * Get company model from context
     */
    public function getCompany(array $context): ?Company
    {
        if (empty($context['company_id'])) {
            return null;
        }

        return Company::find($context['company_id']);
    }

    /**
     * Get user model from context
     */
    public function getUser(array $context): ?User
    {
        if (empty($context['user_id'])) {
            return null;
        }

        return User::find($context['user_id']);
    }
}
