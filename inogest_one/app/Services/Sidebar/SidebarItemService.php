<?php

namespace App\Services\Sidebar;

use Illuminate\Support\Collection;

/**
 * SIDEBAR ITEM SERVICE
 * 
 * Serviço para manipular e formatar itens da sidebar
 */
class SidebarItemService
{
    /**
     * Formatar item para apresentação
     */
    public static function format(array $item): array
    {
        return [
            'label' => $item['label'],
            'icon' => $item['icon'],
            'route' => $item['route'] ?? null,
            'active' => $item['active'] ?? false,
            'badge' => $item['badge'] ?? null,
            'children' => $item['children'] ?? [],
        ];
    }

    /**
     * Formatar grupo para apresentação
     */
    public static function formatGroup(array $group): array
    {
        return [
            'label' => $group['label'],
            'icon' => $group['icon'],
            'order' => $group['order'] ?? 999,
            'items' => collect($group['items'] ?? [])
                ->map(fn($item) => self::format($item))
                ->values()
                ->toArray(),
        ];
    }

    /**
     * Adicionar badge a item
     */
    public static function addBadge(array $item, array $badge): array
    {
        $item['badge'] = $badge;
        return $item;
    }

    /**
     * Marcar item como activo
     */
    public static function markActive(array $item, bool $active = true): array
    {
        $item['active'] = $active;
        return $item;
    }

    /**
     * Ordenar itens por ordem
     */
    public static function sortByOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });

        return $items;
    }

    /**
     * Filtrar itens visíveis
     */
    public static function filterVisible(array $items): array
    {
        return array_filter($items, function ($item) {
            return $item['visible'] ?? true;
        });
    }

    /**
     * Contar itens com badges
     */
    public static function countBadges(array $sidebar): int
    {
        $count = 0;

        foreach ($sidebar as $group) {
            if (isset($group['items'])) {
                foreach ($group['items'] as $item) {
                    if (isset($item['badge'])) {
                        $count += $item['badge']['count'] ?? 1;
                    }
                }
            }
        }

        return $count;
    }

    /**
     * Obter item por rota
     */
    public static function findByRoute(array $sidebar, string $route): ?array
    {
        foreach ($sidebar as $group) {
            if (isset($group['items'])) {
                foreach ($group['items'] as $item) {
                    if (($item['route'] ?? null) === $route) {
                        return $item;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Obter caminho de breadcrumb
     */
    public static function getBreadcrumb(array $sidebar, string $route): array
    {
        $breadcrumb = [];

        foreach ($sidebar as $groupKey => $group) {
            if (isset($group['items'])) {
                foreach ($group['items'] as $item) {
                    if (($item['route'] ?? null) === $route) {
                        $breadcrumb[] = [
                            'label' => $group['label'],
                            'icon' => $group['icon'],
                        ];
                        $breadcrumb[] = [
                            'label' => $item['label'],
                            'icon' => $item['icon'],
                        ];
                        return $breadcrumb;
                    }
                }
            }
        }

        return $breadcrumb;
    }
}
