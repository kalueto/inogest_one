@props(['title', 'icon' => null, 'color' => 'blue', 'data' => [], 'chartType' => 'line'])

<x-widgets.card :title="$title" :icon="$icon" :color="$color">
    <div class="h-48 flex items-center justify-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
        <div class="text-center">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Chart rendering
            </p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                {{ count($data) }} data points
            </p>
        </div>
    </div>
    
    <div class="mt-3 grid grid-cols-2 gap-2">
        @foreach(array_slice($data, 0, 4) as $item)
            <div class="text-xs">
                <p class="text-slate-600 dark:text-slate-400">{{ $item['date'] ?? $item['name'] ?? '' }}</p>
                <p class="font-semibold text-slate-900 dark:text-white">{{ $item['quantity'] ?? $item['value'] ?? '' }}</p>
            </div>
        @endforeach
    </div>
</x-widgets.card>
