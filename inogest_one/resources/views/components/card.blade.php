@props(['padding' => 'p-6', 'shadow' => false])

<div {{ $attributes->merge(['class' => "bg-[var(--bg-card)] border border-[var(--border-card)] {$padding}" . ($shadow ? ' shadow-[var(--shadow-card)]' : '')]) }} 
     style="border-radius: var(--radius-card);">
    {{ $slot }}
</div>
