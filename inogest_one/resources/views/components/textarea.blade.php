{{-- resources/views/components/textarea.blade.php --}}
{{-- Componente de Textarea --}}

@props([
    'name' => '',
    'id' => null,
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 4,
    'maxlength' => null,
    'minlength' => null,
    'error' => false,
    'help' => null,
    'fullWidth' => true,
    'resize' => 'vertical' // none, horizontal, vertical, both
])

@php
$id = $id ?? $name;
$hasError = $error || ($errors && $errors->has($name));

$resizeClasses = [
    'none' => 'resize-none',
    'horizontal' => 'resize-x',
    'vertical' => 'resize-y',
    'both' => 'resize',
];
@endphp

<div class="{{ $fullWidth ? 'w-full' : '' }}">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-slate-700 mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <textarea 
        name="{{ $name }}"
        id="{{ $id }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $maxlength !== null ? 'maxlength="' . $maxlength . '"' : '' }}
        {{ $minlength !== null ? 'minlength="' . $minlength . '"' : '' }}
        {{ $attributes->merge(['class' => 'block w-full rounded-xl border-slate-300 px-4 py-2.5 text-slate-900 placeholder:text-slate-400 ' . ($hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'focus:border-blue-500 focus:ring-blue-500') . ' disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed ' . $resizeClasses[$resize] . ' transition-colors duration-200 shadow-sm sm:text-sm']) }}
    >{{ old($name, $value) }}</textarea>
    
    @if($hasError)
        <p class="mt-1.5 text-sm text-red-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ $errors->first($name) }}
        </p>
    @elseif($help)
        <p class="mt-1.5 text-sm text-slate-500">{{ $help }}</p>
    @endif
</div>
