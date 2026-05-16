@props([
    'sidebar' => [],
    'collapsed' => false,
])

<aside 
    x-data="{ 
        collapsed: @js($collapsed),
        badges: @js(sidebarBadges()),
    }"
    :class="collapsed ? 'w-20' : 'w-64'"
    class="fixed left-0 top-0 h-screen bg-white dark:bg-slate-950 border-r border-slate-200 dark:border-slate-800 transition-all duration-300 z-40 overflow-y-auto"
>
    <!-- Header -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-200 dark:border-slate-800">
        <div x-show="!collapsed" class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center">
                <span class="text-white font-bold text-sm">I</span>
            </div>
            <span class="font-bold text-slate-900 dark:text-white text-sm">InoGest</span>
        </div>

        <button 
            @click="collapsed = !collapsed"
            class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors"
        >
            <svg x-show="!collapsed" class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <svg x-show="collapsed" class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="p-4 space-y-1">
        @forelse($sidebar as $key => $item)
            @if($key === 'dashboard')
                <!-- Dashboard Item -->
                <a 
                    href="{{ route($item['route']) }}"
                    :class="@js(sidebarItemActive($item['route'])) ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50'"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors group"
                >
                    <x-sidebar.icon :icon="$item['icon']" />
                    <span x-show="!collapsed" class="text-sm font-medium">{{ $item['label'] }}</span>
                </a>
            @elseif(isset($item['items']))
                <!-- Group -->
                <div x-data="{ open: true }" class="space-y-1">
                    <button 
                        @click="open = !open"
                        :class="open ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400'"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group"
                    >
                        <x-sidebar.icon :icon="$item['icon']" />
                        <span x-show="!collapsed" class="text-sm font-semibold flex-1 text-left">{{ $item['label'] }}</span>
                        <svg x-show="!collapsed" :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </button>

                    <!-- Group Items -->
                    <div x-show="open" class="space-y-1 pl-2">
                        @foreach($item['items'] as $subKey => $subItem)
                            <a 
                                href="{{ route($subItem['route']) }}"
                                :class="@js(sidebarItemActive($subItem['route'])) ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50'"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors group relative"
                                :title="collapsed ? '{{ $subItem['label'] }}' : ''"
                            >
                                <x-sidebar.icon :icon="$subItem['icon']" size="sm" />
                                <span x-show="!collapsed" class="text-sm">{{ $subItem['label'] }}</span>

                                <!-- Badge -->
                                @if(isset($subItem['badge']))
                                    <span x-show="!collapsed" class="ml-auto inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                                        {{ $subItem['badge']['count'] }}
                                    </span>
                                @endif

                                <!-- Tooltip (Collapsed) -->
                                <x-sidebar.tooltip x-show="collapsed" :label="$subItem['label']" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center py-8">
                <p class="text-sm text-slate-500 dark:text-slate-400">Nenhum menu disponível</p>
            </div>
        @endforelse
    </nav>

    <!-- Footer -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div x-show="!collapsed" class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->role?->name }}</p>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content Offset -->
<div :class="collapsed ? 'ml-20' : 'ml-64'" class="transition-all duration-300">
    {{ $slot }}
</div>
