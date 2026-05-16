@props(['endpoint', 'label' => 'Assistente IA', 'icon' => 'sparkles'])

<button 
    x-data="{ loading: false, response: null }"
    @click="
        loading = true;
        fetch('{{ $endpoint }}')
            .then(r => r.json())
            .then(data => {
                response = data;
                loading = false;
                $dispatch('ai-response', data);
            })
            .catch(() => loading = false)
    "
    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-xs font-bold rounded-xl hover:from-purple-700 hover:to-indigo-700 transition-all shadow-lg disabled:opacity-50"
    :disabled="loading"
>
    <i data-lucide="{{ $icon }}" class="w-4 h-4" x-show="!loading"></i>
    <svg x-show="loading" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    <span x-text="loading ? 'Analisando...' : '{{ $label }}'"></span>
</button>
