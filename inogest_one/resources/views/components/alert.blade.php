@props(['type' => 'info', 'dismissible' => false])

@php
    $types = [
        'success' => 'bg-[var(--nexa-success-light)] border-[var(--nexa-success)] text-[var(--nexa-success-dark)]',
        'danger' => 'bg-[var(--nexa-danger-light)] border-[var(--nexa-danger)] text-[var(--nexa-danger-dark)]',
        'warning' => 'bg-[var(--nexa-warning-light)] border-[var(--nexa-warning)] text-[var(--nexa-warning-dark)]',
        'info' => 'bg-[var(--nexa-primary-light)] border-[var(--nexa-primary)] text-[var(--nexa-primary-dark)]',
    ];
    
    $icons = [
        'success' => 'fas fa-check-circle',
        'danger' => 'fas fa-exclamation-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'info' => 'fas fa-info-circle',
    ];
@endphp

<div x-data="{ show: true }" x-show="show" x-transition.duration.300ms 
     class="p-4 border-l-4 {{ $types[$type] }}" style="border-radius: var(--radius-card);">
    <div class="flex items-start gap-3">
        <i class="{{ $icons[$type] }} mt-0.5"></i>
        <div class="flex-1 text-sm">
            {{ $slot }}
        </div>
        @if($dismissible)
            <button @click="show = false" class="opacity-50 hover:opacity-100 transition-opacity">
                <i class="fas fa-times"></i>
            </button>
        @endif
    </div>
</div>
