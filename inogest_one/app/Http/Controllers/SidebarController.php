<?php

namespace App\Http\Controllers;

use App\Services\Sidebar\SidebarManager;
use App\Services\Sidebar\SidebarResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * SIDEBAR CONTROLLER
 * 
 * Endpoints para sidebar dinâmica
 */
class SidebarController extends Controller
{
    /**
     * Obter sidebar do utilizador actual
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $manager = new SidebarManager();
        $sidebar = $manager->resolve($user, $tenant);

        return response()->json([
            'sidebar' => $sidebar,
            'context' => $this->getContext($user, $tenant),
        ]);
    }

    /**
     * Obter badges da sidebar
     */
    public function badges(): JsonResponse
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $resolver = new SidebarResolver($user, $tenant);
        $badges = $resolver->resolveBadges();

        return response()->json([
            'badges' => $badges,
            'total' => array_sum(array_column($badges, 'count')),
        ]);
    }

    /**
     * Obter contexto operacional
     */
    public function context(): JsonResponse
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $resolver = new SidebarResolver($user, $tenant);
        $context = $resolver->resolveContext();

        return response()->json($context);
    }

    /**
     * Obter contexto
     */
    protected function getContext($user, $tenant): array
    {
        return [
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'plan' => $tenant->plan,
            ],
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role?->name,
                'profile' => $user->operationalProfile?->name,
            ],
            'enabled_modules' => $tenant->enabled_modules ?? [],
        ];
    }
}
