<?php

namespace App\Services\Widgets;

use Illuminate\Support\Facades\Cache;

class WidgetDataService
{
    protected WidgetRegistry $registry;

    public function __construct(WidgetRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function getData(string $widgetKey, $user = null): array
    {
        $widget = $this->registry->get($widgetKey);
        if (!$widget) {
            return ['error' => 'Widget not found'];
        }

        $cacheKey = $this->getCacheKey($widgetKey, $user);
        $cacheMinutes = $widget['cache_minutes'] ?? 30;

        return Cache::remember($cacheKey, now()->addMinutes($cacheMinutes), function () use ($widgetKey, $user) {
            return $this->fetchData($widgetKey, $user);
        });
    }

    protected function fetchData(string $widgetKey, $user): array
    {
        $providerClass = $this->getProviderClass($widgetKey);

        if (!class_exists($providerClass)) {
            return ['error' => "Provider not found: {$providerClass}"];
        }

        $provider = app($providerClass);
        return $provider->provide($user);
    }

    protected function getProviderClass(string $widgetKey): string
    {
        $class = str_replace('_', '', ucwords($widgetKey, '_'));
        return "App\\Services\\Widgets\\DataProviders\\{$class}DataProvider";
    }

    protected function getCacheKey(string $widgetKey, $user): string
    {
        $tenantId = $user?->tenant_id ?? 'global';
        $userId = $user?->id ?? 'guest';
        return "widget:{$widgetKey}:tenant:{$tenantId}:user:{$userId}";
    }

    public function invalidateCache(string $widgetKey, $user = null): void
    {
        $cacheKey = $this->getCacheKey($widgetKey, $user);
        Cache::forget($cacheKey);
    }

    public function invalidateTenantWidgets($tenantId): void
    {
        Cache::tags(["tenant:{$tenantId}"])->flush();
    }
}
