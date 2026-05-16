@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'loading' => false,
    'type' => 'button'
])

@php
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
    ];
    
    $variants = [
        'primary' => 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)]',
        'secondary' => 'bg-[var(--bg-muted)] text-[var(--fg-base)] hover:bg-[var(--bg-card-hover)] border border-[var(--border)]',
        'success' => 'bg-[var(--success)] text-white hover:opacity-90',
        'danger' => 'bg-[var(--danger)] text-white hover:opacity-90',
        'warning' => 'bg-[var(--warning)] text-white hover:opacity-90',
        'outline' => 'border border-[var(--accent)] text-[var(--accent)] hover:bg-[var(--accent-subtle)]',
        'ghost' => 'text-[var(--fg-muted)] hover:text-[var(--accent)] hover:bg-[var(--bg-card-hover)]',
    ];
    
    $baseClass = "inline-flex items-center justify-center gap-2 font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[var(--nexa-primary)] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed";
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $variantClass = $variants[$variant] ?? $variants['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClass} {$sizeClass} {$variantClass}"]) }} 
        style="border-radius: var(--radius-button);" 
        {{ $loading ? 'disabled' : '' }}>
    @if($loading)
        <i class="fas fa-circle-notch fa-spin"></i>
    @elseif($icon)
        @if(is_string($icon))
            <i class="{{ $icon }}"></i>
        @else
            {{ $icon }}
        @endif
    @endif
    {{ $slot }}
</button>
