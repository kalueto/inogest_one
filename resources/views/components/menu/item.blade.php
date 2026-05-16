@props([
    'route' => '#',
    'icon',
    'label',
    'active' => false,
    'disabled' => false,
    'badge' => null,
    'tooltip' => null,
    'upgradeRequired' => false
])

@if($disabled || $upgradeRequired)
    <div class="relative group">
        <span class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-slate-400 dark:text-slate-500 cursor-not-allowed"
              :title="!sidebarOpen ? '{{ $label }} (Bloqueado)' : ''">
            <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">{{ $label }}</span>
            @if($upgradeRequired)
                <span x-show="sidebarOpen" class="ml-auto px-2 py-0.5 bg-amber-100 text-amber-700 text-xs font-semibold rounded">PRO</span>
            @endif
        </span>
        @if($tooltip)
            <div class="absolute left-full ml-2 top-0 hidden group-hover:block z-50 w-48 px-3 py-2 bg-slate-900 text-white text-xs rounded-lg shadow-lg">
                {{ $tooltip }}
                @if($upgradeRequired)
                    <a href="#" class="block mt-2 text-amber-400 hover:text-amber-300">Fazer upgrade →</a>
                @endif
            </div>
        @endif
    </div>
@else
    <a href="{{ $route }}"
       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-all {{ $active ? 'text-accent font-semibold bg-accent/5' : 'text-slate-500 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-900' }}"
       aria-label="{{ $label }}"
       :title="!sidebarOpen ? '{{ $label }}' : ''">
        <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0"></i>
        <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">{{ $label }}</span>
        @if($badge)
            <span x-show="sidebarOpen" class="ml-auto px-2 py-0.5 bg-red-500 text-white text-xs font-bold rounded-full">{{ $badge }}</span>
        @endif
    </a>
@endif
