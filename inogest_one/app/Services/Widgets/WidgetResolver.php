<?php

namespace App\Services\Widgets;

class WidgetResolver
{
    protected WidgetRegistry $registry;
    protected WidgetVisibilityService $visibilityService;
    protected WidgetDataService $dataService;

    public function __construct(
        WidgetRegistry $registry,
        WidgetVisibilityService $visibilityService,
        WidgetDataService $dataService
    ) {
        $this->registry = $registry;
        $this->visibilityService = $visibilityService;
        $this->dataService = $dataService;
    }

    public function resolve($user = null): array
    {
        $visibleWidgets = $this->visibilityService->getVisibleWidgets($user);
        $resolved = [];

        foreach ($visibleWidgets as $key => $widget) {
            $resolved[$key] = [
                'key' => $key,
                'label' => $widget['label'],
                'description' => $widget['description'] ?? null,
                'view' => $widget['view'],
                'type' => $widget['type'],
                'priority' => $widget['priority'],
                'icon' => $widget['icon'],
                'color' => $widget['color'],
                'module' => $widget['module'],
                'data' => $this->dataService->getData($key, $user),
            ];
        }

        return $resolved;
    }

    public function resolveByProfile(string $profile, $user = null): array
    {
        $visibleWidgets = $this->visibilityService->getVisibleWidgets($user);
        
        $profileWidgets = array_filter($visibleWidgets, function ($widget) use ($profile) {
            return in_array($profile, $widget['profiles'] ?? []);
        });

        return $this->registry->sortByPriority($profileWidgets);
    }

    public function resolveByType(string $type, $user = null): array
    {
        $visibleWidgets = $this->visibilityService->getVisibleWidgets($user);
        
        $typeWidgets = array_filter($visibleWidgets, fn($w) => $w['type'] === $type);

        return $this->registry->sortByPriority($typeWidgets);
    }

    public function resolveCritical($user = null): array
    {
        $visibleWidgets = $this->visibilityService->getVisibleWidgets($user);
        
        $critical = array_filter($visibleWidgets, fn($w) => $w['priority'] === 'critical');

        return $critical;
    }
}
