@props(['title', 'value', 'icon', 'trend' => null, 'trendValue' => null, 'color' => 'primary'])

@php
    $colors = [
        'primary' => 'bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)]',
        'success' => 'bg-[var(--nexa-success-light)] text-[var(--nexa-success)]',
        'danger' => 'bg-[var(--nexa-danger-light)] text-[var(--nexa-danger)]',
        'warning' => 'bg-[var(--nexa-warning-light)] text-[var(--nexa-warning)]',
    ];
@endphp

<div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm text-[var(--text-muted)]">{{ $title }}</p>
            <p class="text-2xl font-bold text-[var(--text-primary)] mt-1">{{ $value }}</p>
            @if($trend)
                <div class="flex items-center gap-1 mt-2">
                    <i class="fas fa-arrow-{{ $trend === 'up' ? 'up' : 'down' }} text-xs {{ $trend === 'up' ? 'text-[var(--nexa-success)]' : 'text-[var(--nexa-danger)]' }}"></i>
                    <span class="text-xs {{ $trend === 'up' ? 'text-[var(--nexa-success)]' : 'text-[var(--nexa-danger)]' }}">{{ $trendValue }}</span>
                    <span class="text-xs text-[var(--text-muted)]">vs período anterior</span>
                </div>
            @endif
        </div>
        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $colors[$color] ?? $colors['primary'] }}">
            @if(is_string($icon))
                <i class="{{ $icon }} text-xl"></i>
            @else
                {{ $icon }}
            @endif
        </div>
    </div>
</div>
