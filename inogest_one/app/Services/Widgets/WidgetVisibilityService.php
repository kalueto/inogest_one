<?php

namespace App\Services\Widgets;

use Illuminate\Support\Facades\Auth;

class WidgetVisibilityService
{
    protected WidgetRegistry $registry;

    public function __construct(WidgetRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function isVisible(string $widgetKey, $user = null): bool
    {
        $user = $user ?? Auth::user();
        if (!$user) {
            return false;
        }

        $widget = $this->registry->get($widgetKey);
        if (!$widget) {
            return false;
        }

        // Check module is active
        if (!$this->isModuleActive($widget['module'], $user)) {
            return false;
        }

        // Check role
        if (!empty($widget['roles']) && !in_array($user->role, $widget['roles'])) {
            return false;
        }

        // Check profile
        if (!empty($widget['profiles']) && !in_array($user->operational_profile, $widget['profiles'])) {
            return false;
        }

        // Check permissions
        if (!empty($widget['permissions'])) {
            foreach ($widget['permissions'] as $permission) {
                if (!$user->hasPermission($permission)) {
                    return false;
                }
            }
        }

        return true;
    }

    public function getVisibleWidgets($user = null): array
    {
        $user = $user ?? Auth::user();
        if (!$user) {
            return [];
        }

        $visible = [];
        foreach ($this->registry->all() as $key => $widget) {
            if ($this->isVisible($key, $user)) {
                $visible[$key] = $widget;
            }
        }

        return $this->registry->sortByPriority($visible);
    }

    protected function isModuleActive(string $module, $user): bool
    {
        $activatedModules = $user->tenant?->activated_modules ?? [];
        
        if (empty($activatedModules)) {
            return true;
        }

        return in_array($module, $activatedModules);
    }
}
