@props(['title', 'icon', 'active' => false])

<div x-data="{ open: {{ $active ? 'true' : 'false' }} }">
    <button @click="sidebarOpen ? (open = !open) : (sidebarOpen = true, open = true)" 
            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ $active ? 'bg-accent/10 text-accent' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900' }}"
            :title="!sidebarOpen ? '{{ $title }}' : ''">
        <i data-lucide="{{ $icon }}" class="w-4 h-4 flex-shrink-0"></i>
        <span x-show="sidebarOpen" x-transition.opacity class="text-sm font-semibold flex-1 text-left whitespace-nowrap">{{ $title }}</span>
        <i x-show="sidebarOpen" x-transition.opacity data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''"></i>
    </button>
    <div x-show="open && sidebarOpen" x-transition class="mt-1 ml-4 pl-4 border-l-2 border-slate-100 dark:border-slate-700 space-y-0.5">
        {{ $slot }}
    </div>
</div>
