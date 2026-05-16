@props(['title', 'icon' => null, 'color' => 'blue', 'items' => [], 'totalItems' => 0])

<x-widgets.card :title="$title" :icon="$icon" :color="$color">
    <div class="space-y-2">
        @forelse($items as $item)
            <div class="flex items-start justify-between p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-2xl transition-colors">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900 dark:text-white truncate">
                        {{ $item['product_name'] ?? $item['name'] ?? $item['description'] }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        {{ $item['created_at'] ?? $item['date'] ?? '' }}
                    </p>
                </div>
                <div class="ml-2 text-right">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">
                        {{ $item['quantity'] ?? $item['total_value'] ?? $item['amount'] ?? '' }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500 dark:text-slate-400">No recent activity</p>
        @endforelse
    </div>
    
    @if($totalItems > 0)
        <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800">
            <p class="text-xs font-medium text-slate-600 dark:text-slate-400">
                {{ $totalItems }} total items
            </p>
        </div>
    @endif
</x-widgets.card>
