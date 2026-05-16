@props(['label' => null, 'error' => null, 'icon' => null, 'required' => false])

<div class="space-y-1">
    @if($label)
        <label class="block text-sm font-medium text-[var(--text-primary)]">
            {{ $label }}
            @if($required)
                <span class="text-[var(--nexa-danger)] ml-1">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        @if($icon)
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)]">
                @if(is_string($icon))
                    <i class="{{ $icon }}"></i>
                @else
                    {{ $icon }}
                @endif
            </div>
        @endif
        
        <input {{ $attributes->merge(['class' => 'w-full px-3 py-2 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:ring-2 focus:ring-[var(--nexa-primary)] focus:border-transparent transition-all duration-200' . ($icon ? ' pl-10' : '') . ($error ? ' border-[var(--nexa-danger)] ring-1 ring-[var(--nexa-danger)]' : '')]) }} 
               style="border-radius: var(--radius-input);">
    </div>
    
    @if($error)
        <p class="text-xs text-[var(--nexa-danger)] mt-1">{{ $error }}</p>
    @endif
</div>
