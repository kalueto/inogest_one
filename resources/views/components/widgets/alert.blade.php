@props(['title', 'icon' => null, 'color' => 'red', 'alerts' => [], 'totalAlerts' => 0])

<x-widgets.card :title="$title" :icon="$icon" :color="$color" priority="critical">
    <div class="space-y-2">
        @forelse($alerts as $alert)
            <div class="flex items-start gap-3 p-3 bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 rounded-2xl border border-{{ $color }}-200 dark:border-{{ $color }}-800">
                <div class="flex-shrink-0 mt-0.5">
                    <x-icon name="AlertCircle" class="w-4 h-4 text-{{ $color }}-600 dark:text-{{ $color }}-400" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-{{ $color }}-900 dark:text-{{ $color }}-200">
                        {{ $alert['product_name'] ?? $alert['title'] }}
                    </p>
                    <p class="text-xs text-{{ $color }}-700 dark:text-{{ $color }}-300 mt-0.5">
                        {{ $alert['area_name'] ?? $alert['description'] }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500 dark:text-slate-400">No alerts</p>
        @endforelse
    </div>
    
    @if($totalAlerts > 0)
        <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800">
            <p class="text-xs font-medium text-slate-600 dark:text-slate-400">
                {{ $totalAlerts }} total alerts
            </p>
        </div>
    @endif
</x-widgets.card>
