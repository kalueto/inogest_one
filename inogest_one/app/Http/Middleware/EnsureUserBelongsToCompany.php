<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserBelongsToCompany
{
    /**
     * Set the current tenant and block cross-tenant access.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Super admin bypasses tenant enforcement
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            app()->instance('current_company_id', null);
            return $next($request);
        }

        // All normal users must have company_id
        if (empty($user->company_id)) {
            abort(403, 'User is not assigned to any company.');
        }

        // Set current_company_id for global scopes
        app()->instance('current_company_id', $user->company_id);

        // Optionally validate route company parameter
        if ($request->route('company') && $request->route('company') !== $user->company_id) {
            abort(403, 'Access to this company is forbidden.');
        }

        return $next($request);
    }
}
