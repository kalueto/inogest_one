<?php

namespace App\Services\Widgets;

class WidgetRegistry
{
    protected array $widgets = [];

    public function __construct()
    {
        $this->loadWidgets();
    }

    protected function loadWidgets(): void
    {
        $this->widgets = config('widgets', []);
    }

    public function all(): array
    {
        return $this->widgets;
    }

    public function get(string $key): ?array
    {
        return $this->widgets[$key] ?? null;
    }

    public function exists(string $key): bool
    {
        return isset($this->widgets[$key]);
    }

    public function byModule(string $module): array
    {
        return array_filter($this->widgets, fn($w) => $w['module'] === $module);
    }

    public function byType(string $type): array
    {
        return array_filter($this->widgets, fn($w) => $w['type'] === $type);
    }

    public function byPriority(string $priority): array
    {
        return array_filter($this->widgets, fn($w) => $w['priority'] === $priority);
    }

    public function sortByPriority(array $widgets): array
    {
        $priority = ['critical' => 0, 'high' => 1, 'normal' => 2, 'low' => 3];
        
        usort($widgets, fn($a, $b) => 
            ($priority[$a['priority']] ?? 999) <=> ($priority[$b['priority']] ?? 999)
        );

        return $widgets;
    }
}
