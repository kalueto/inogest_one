@props(['title', 'value', 'icon' => null, 'color' => 'green', 'trend' => null, 'trendValue' => null])

<x-widgets.card :title="$title" :icon="$icon" :color="$color">
    <div class="flex items-baseline justify-between">
        <div class="text-3xl font-bold text-slate-900 dark:text-white">
            {{ $value }}
        </div>
        @if($trend)
            <div class="flex items-center gap-1 text-sm font-medium {{ $trend === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                @if($trend === 'up')
                    <x-icon name="TrendingUp" class="w-4 h-4" />
                @else
                    <x-icon name="TrendingDown" class="w-4 h-4" />
                @endif
                {{ $trendValue }}
            </div>
        @endif
    </div>
</x-widgets.card>
