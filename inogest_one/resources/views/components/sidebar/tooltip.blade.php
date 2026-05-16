@props([
    'label' => '',
])

<div class="absolute left-full ml-2 px-2 py-1 bg-slate-900 dark:bg-slate-700 text-white dark:text-slate-100 text-xs font-medium rounded whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50">
    {{ $label }}
    <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-slate-900 dark:border-r-slate-700"></div>
</div>
