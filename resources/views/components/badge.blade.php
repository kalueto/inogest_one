@props(['variant' => 'default'])

@php
    $variants = [
        'default' => 'bg-[var(--bg-input)] text-[var(--text-secondary)]',
        'primary' => 'bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)]',
        'success' => 'bg-[var(--nexa-success-light)] text-[var(--nexa-success)]',
        'danger' => 'bg-[var(--nexa-danger-light)] text-[var(--nexa-danger)]',
        'warning' => 'bg-[var(--nexa-warning-light)] text-[var(--nexa-warning)]',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 text-xs font-medium {$variants[$variant]}"]) }} 
      style="border-radius: var(--radius-tag);">
    {{ $slot }}
</span>
