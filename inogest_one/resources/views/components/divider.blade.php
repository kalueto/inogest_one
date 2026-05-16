@props(['text' => null])

<div class="relative">
    <div class="absolute inset-0 flex items-center">
        <div class="w-full border-t border-[var(--border-card)]"></div>
    </div>
    @if($text)
        <div class="relative flex justify-center text-sm">
            <span class="px-3 bg-[var(--bg-card)] text-[var(--text-muted)]">{{ $text }}</span>
        </div>
    @endif
</div>
