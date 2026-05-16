<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\OperationalProfile;
use App\Models\UserOperationalAssignment;

class OperationalContextMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if ($user) {
            // Se não tiver perfil operacional activo, definir um padrão
            $activeProfile = $user->getPrimaryOperationalProfile();
            
            if (!$activeProfile) {
                // Atribuir perfil padrão baseado na role
                $defaultProfile = $this->getDefaultProfileForRole($user);
                if ($defaultProfile) {
                    $user->switchOperationalProfile($defaultProfile->id);
                    $activeProfile = $defaultProfile;
                }
            }
            
            // Compartilhar com todas as views
            view()->share('currentOperationalProfile', $activeProfile);
            view()->share('currentOperationalArea', $user->getCurrentOperationalArea());
        }
        
        return $next($request);
    }
    
    protected function getDefaultProfileForRole($user)
    {
        $hierarchy = $user->hierarchyLevel();
        
        if ($hierarchy >= \App\Enums\RoleLevel::PCA->value) {
            return OperationalProfile::where('slug', 'pca_executivo')->first();
        }
        if ($hierarchy >= \App\Enums\RoleLevel::DIRECTOR->value) {
            return OperationalProfile::where('slug', 'contabilista')->first();
        }
        if ($hierarchy >= \App\Enums\RoleLevel::GESTOR->value) {
            return OperationalProfile::where('slug', 'supervisor_administrativo')->first();
        }
        if ($hierarchy >= \App\Enums\RoleLevel::SUPERVISOR->value) {
            return OperationalProfile::where('slug', 'tecnico_compras')->first();
        }
        
        return OperationalProfile::where('slug', 'chefe_cozinha')->first();
    }
}
