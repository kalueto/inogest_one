<div class="p-6 bg-white rounded-lg shadow-sm">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Status de Integração Operacional</h2>
            <p class="text-gray-500 mt-1">Monitorização da baixa de stock e custos reais baseada em vendas.</p>
        </div>
        <div class="flex space-x-3">
            <button wire:click="refreshStats" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Actualizar
            </button>
            <button wire:click="processPending" wire:loading.attr="disabled" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center shadow-md">
                <span wire:loading.remove wire:target="processPending">Processar Pendentes</span>
                <span wire:loading wire:target="processPending">Processando...</span>
                <svg wire:loading.remove wire:target="processPending" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mensagens de Feedback -->
    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('warning'))
        <div class="mb-6 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded shadow-sm">
            {{ session('warning') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Cards de Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
            <span class="text-blue-600 text-sm font-semibold uppercase tracking-wider">Total de Vendas</span>
            <div class="text-3xl font-bold text-blue-800 mt-1">{{ number_format($stats['total_sales']) }}</div>
        </div>
        
        <div class="bg-green-50 p-6 rounded-xl border border-green-100">
            <span class="text-green-600 text-sm font-semibold uppercase tracking-wider">Integradas OK</span>
            <div class="text-3xl font-bold text-green-800 mt-1">{{ number_format($stats['integrated']) }}</div>
            <div class="mt-2 text-xs text-green-600">
                @if($stats['total_sales'] > 0)
                    {{ round(($stats['integrated'] / $stats['total_sales']) * 100) }}% do total
                @endif
            </div>
        </div>

        <div class="bg-orange-50 p-6 rounded-xl border border-orange-100">
            <span class="text-orange-600 text-sm font-semibold uppercase tracking-wider">Pendentes</span>
            <div class="text-3xl font-bold text-orange-800 mt-1">{{ number_format($stats['pending']) }}</div>
            <div class="mt-2 text-xs text-orange-600 italic">Aguardando processamento</div>
        </div>

        <div class="bg-red-50 p-6 rounded-xl border border-red-100">
            <span class="text-red-600 text-sm font-semibold uppercase tracking-wider">Com Erros</span>
            <div class="text-3xl font-bold text-red-800 mt-1">{{ number_format($stats['failed']) }}</div>
            <div class="mt-2 text-xs text-red-600">Falta de stock ou ficha técnica</div>
        </div>
    </div>

    <!-- Informações Adicionais -->
    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Como funciona a integração?
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-gray-600">
            <div class="flex flex-col">
                <span class="font-bold text-blue-700 mb-1">1. Mapeamento</span>
                <p>O sistema localiza a Ficha Técnica baseada no nome do artigo vendido no Espelhamento.</p>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-blue-700 mb-1">2. Baixa de Stock</span>
                <p>Abate automaticamente as doses da Área Operacional correspondente.</p>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-blue-700 mb-1">3. Apuração</span>
                <p>Calcula o custo real consumido e actualiza o relatório de Apuração de Custos diário.</p>
            </div>
        </div>
    </div>
</div>
