@props(['companies' => []])

@if(auth()->check() && auth()->user()->isSuperAdmin())
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" type="button" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        @if(session('selected_company_id'))
            {{ \App\Models\Company::find(session('selected_company_id'))->name ?? 'Selecionar Empresa' }}
        @else
            Selecionar Empresa
        @endif
        <svg class="ml-2 -mr-0.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
        </svg>
    </button>

    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" style="display: none;">
        <div class="p-4">
            <div class="mb-3">
                <input type="text" x-ref="search" @input="filterCompanies($event.target.value)" placeholder="Procurar empresa..." class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
            </div>
            <div class="max-h-64 overflow-y-auto space-y-1">
                @forelse($companies as $company)
                <form action="{{ route('admin.company.select') }}" method="POST" class="company-item">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $company->id }}">
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg hover:bg-blue-50 transition-colors {{ session('selected_company_id') == $company->id ? 'bg-blue-100 font-semibold' : '' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-gray-900 company-name">{{ $company->name }}</div>
                                <div class="text-xs text-gray-500">{{ $company->nif }}</div>
                            </div>
                            @if(session('selected_company_id') == $company->id)
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            @endif
                        </div>
                    </button>
                </form>
                @empty
                <div class="text-center py-4 text-gray-500 text-sm">
                    Nenhuma empresa encontrada
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function filterCompanies(searchTerm) {
    const items = document.querySelectorAll('.company-item');
    const term = searchTerm.toLowerCase();
    
    items.forEach(item => {
        const name = item.querySelector('.company-name').textContent.toLowerCase();
        item.style.display = name.includes(term) ? '' : 'none';
    });
}
</script>
@endif
