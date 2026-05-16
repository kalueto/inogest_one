<?php

use App\Services\Widgets\WidgetManager;
use Illuminate\Support\Facades\Auth;

if (!function_exists('widgetManager')) {
    function widgetManager(): WidgetManager
    {
        return app(WidgetManager::class);
    }
}

if (!function_exists('currentWidgets')) {
    function currentWidgets($user = null): array
    {
        return widgetManager()->getVisibleWidgets($user ?? Auth::user());
    }
}

if (!function_exists('widgetVisible')) {
    function widgetVisible(string $widgetKey, $user = null): bool
    {
        return widgetManager()->isWidgetVisible($widgetKey, $user ?? Auth::user());
    }
}

if (!function_exists('widgetData')) {
    function widgetData(string $widgetKey, $user = null): array
    {
        return widgetManager()->getWidgetData($widgetKey, $user ?? Auth::user());
    }
}

if (!function_exists('resolveWidgets')) {
    function resolveWidgets($user = null): array
    {
        return widgetManager()->resolveWidgets($user ?? Auth::user());
    }
}

if (!function_exists('widgetsByProfile')) {
    function widgetsByProfile(string $profile, $user = null): array
    {
        return widgetManager()->resolveByProfile($profile, $user ?? Auth::user());
    }
}

if (!function_exists('widgetsByType')) {
    function widgetsByType(string $type, $user = null): array
    {
        return widgetManager()->resolveByType($type, $user ?? Auth::user());
    }
}

if (!function_exists('criticalWidgets')) {
    function criticalWidgets($user = null): array
    {
        return widgetManager()->resolveCritical($user ?? Auth::user());
    }
}

if (!function_exists('invalidateWidget')) {
    function invalidateWidget(string $widgetKey, $user = null): void
    {
        widgetManager()->invalidateWidget($widgetKey, $user ?? Auth::user());
    }
}

if (!function_exists('invalidateTenantWidgets')) {
    function invalidateTenantWidgets($tenantId): void
    {
        widgetManager()->invalidateTenant($tenantId);
    }
}
