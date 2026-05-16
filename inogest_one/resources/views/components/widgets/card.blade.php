@props(['title', 'icon' => null, 'color' => 'slate', 'priority' => 'normal'])

<div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between mb-4">
        <div>
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
            @if($priority === 'critical')
                <span class="inline-block mt-1 px-2 py-1 text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full">
                    Critical
                </span>
            @endif
        </div>
        @if($icon)
            <div class="text-{{ $color }}-500 dark:text-{{ $color }}-400">
                <x-icon :name="$icon" class="w-5 h-5" />
            </div>
        @endif
    </div>
    
    <div class="space-y-3">
        {{ $slot }}
    </div>
</div>
