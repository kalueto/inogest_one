<?php

namespace App\Services\Widgets;

class WidgetManager
{
    protected WidgetRegistry $registry;
    protected WidgetVisibilityService $visibilityService;
    protected WidgetDataService $dataService;
    protected WidgetResolver $resolver;

    public function __construct(
        WidgetRegistry $registry,
        WidgetVisibilityService $visibilityService,
        WidgetDataService $dataService,
        WidgetResolver $resolver
    ) {
        $this->registry = $registry;
        $this->visibilityService = $visibilityService;
        $this->dataService = $dataService;
        $this->resolver = $resolver;
    }

    public function getVisibleWidgets($user = null): array
    {
        return $this->visibilityService->getVisibleWidgets($user);
    }

    public function isWidgetVisible(string $widgetKey, $user = null): bool
    {
        return $this->visibilityService->isVisible($widgetKey, $user);
    }

    public function getWidgetData(string $widgetKey, $user = null): array
    {
        return $this->dataService->getData($widgetKey, $user);
    }

    public function resolveWidgets($user = null): array
    {
        return $this->resolver->resolve($user);
    }

    public function resolveByProfile(string $profile, $user = null): array
    {
        return $this->resolver->resolveByProfile($profile, $user);
    }

    public function resolveByType(string $type, $user = null): array
    {
        return $this->resolver->resolveByType($type, $user);
    }

    public function resolveCritical($user = null): array
    {
        return $this->resolver->resolveCritical($user);
    }

    public function invalidateWidget(string $widgetKey, $user = null): void
    {
        $this->dataService->invalidateCache($widgetKey, $user);
    }

    public function invalidateTenant($tenantId): void
    {
        $this->dataService->invalidateTenantWidgets($tenantId);
    }

    public function getRegistry(): WidgetRegistry
    {
        return $this->registry;
    }
}
