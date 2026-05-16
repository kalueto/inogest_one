<div class="min-h-screen bg-slate-50 dark:bg-slate-950 p-4 md:p-8">
    <div class="max-w-5xl mx-auto space-y-8">
        {{-- Cabeçalho --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Importação de Vendas</h1>
                <p class="text-slate-500 dark:text-slate-400">Sincronize o faturamento externo com seu estoque e custos.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Motor de Integração Ativo</span>
                </div>
            </div>
        </div>

        {{-- Alertas de Sessão --}}
        @if (session()->has('success'))
            <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 rounded-2xl flex items-center gap-3 text-emerald-800 dark:text-emerald-400 animate-in fade-in slide-in-from-top-4">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 p-4 rounded-2xl flex items-center gap-3 text-rose-800 dark:text-rose-400 animate-in fade-in slide-in-from-top-4">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Coluna de Upload --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none rounded-3xl overflow-hidden">
                    <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50">
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600"></i>
                            Carregar Relatório
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <form wire:submit.prevent="import" class="space-y-6">
                            <div 
                                x-data="{ isUploading: false, progress: 0 }"
                                x-on:livewire-upload-start="isUploading = true"
                                x-on:livewire-upload-finish="isUploading = false"
                                x-on:livewire-upload-error="isUploading = false"
                                x-on:livewire-upload-progress="progress = $event.detail.progress"
                                class="relative"
                            >
                                <label for="fileInput" class="group relative flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-3xl cursor-pointer bg-slate-50 dark:bg-slate-900/50 hover:bg-white dark:hover:bg-slate-900 transition-all hover:border-blue-500 dark:hover:border-blue-400">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                        <div class="w-16 h-16 bg-blue-50 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                            @if($file)
                                                <i data-lucide="file-check" class="w-8 h-8 text-emerald-500"></i>
                                            @else
                                                <i data-lucide="file-spreadsheet" class="w-8 h-8 text-blue-600"></i>
                                            @endif
                                        </div>
                                        
                                        @if($file)
                                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200 truncate max-w-full px-4">
                                                {{ $file->getClientOriginalName() }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-1">{{ number_format($file->getSize() / 1024, 2) }} KB</p>
                                        @else
                                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mb-1">Selecione o arquivo</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Excel ou CSV (Máx. 10MB)</p>
                                        @endif
                                    </div>
                                    <input type="file" wire:model="file" class="hidden" id="fileInput">
                                </label>

                                {{-- Progress Bar --}}
                                <div x-show="isUploading" class="mt-4">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-semibold text-blue-600 uppercase">Enviando...</span>
                                        <span class="text-xs font-semibold text-blue-600" x-text="progress + '%'"></span>
                                    </div>
                                    <div class="overflow-hidden h-1.5 text-xs flex rounded bg-blue-100 dark:bg-blue-900/30">
                                        <div :style="'width: ' + progress + '%'" class="shadow-none flex flex-col text-center white-space-nowrap text-white justify-center bg-blue-600 transition-all duration-300"></div>
                                    </div>
                                </div>

                                @error('file') 
                                    <p class="mt-2 text-xs text-rose-500 font-medium">{{ $message }}</p> 
                                @enderror
                            </div>

                            <button 
                                type="submit" 
                                @if(!$file || $isUploading) disabled @endif
                                class="w-full bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 dark:hover:bg-blue-500 text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-blue-500/20 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                            >
                                <span wire:loading.remove wire:target="import">Processar Importação</span>
                                <span wire:loading wire:target="import" class="flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Processando...
                                </span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-blue-600 rounded-3xl p-6 text-white shadow-xl shadow-blue-500/20">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white/20 rounded-xl">
                            <i data-lucide="info" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-1">Dica Pro</h3>
                            <p class="text-blue-100 text-sm leading-relaxed">
                                O sistema identifica automaticamente as colunas de Artigo, Quantidade e Valor. Certifique-se que o cabeçalho está na primeira linha.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Coluna de Histórico --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none rounded-3xl overflow-hidden">
                    <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <i data-lucide="history" class="w-5 h-5 text-blue-600"></i>
                            Histórico de Importações
                        </h2>
                        <button wire:click="loadImportLogs" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                            <i data-lucide="refresh-cw" class="w-4 h-4 text-slate-500"></i>
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-900/50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Data/Arquivo</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">Registros</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                @forelse($importLogs as $log)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-slate-800 dark:text-white group-hover:text-blue-600 transition-colors">{{ $log->filename }}</span>
                                                <span class="text-xs text-slate-500">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-3">
                                                <div class="text-center">
                                                    <p class="text-xs font-bold text-slate-800 dark:text-white">{{ $log->imported_rows }}</p>
                                                    <p class="text-[10px] text-slate-500 uppercase">Ok</p>
                                                </div>
                                                <div class="w-px h-6 bg-slate-200 dark:bg-slate-600"></div>
                                                <div class="text-center">
                                                    <p class="text-xs font-bold text-rose-500">{{ $log->failed_rows }}</p>
                                                    <p class="text-[10px] text-slate-500 uppercase">Falhas</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusClasses = [
                                                    'completed' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                                    'processing' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 animate-pulse',
                                                    'failed' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                                    'pending' => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-400',
                                                ];
                                                $statusLabel = [
                                                    'completed' => 'Concluído',
                                                    'processing' => 'Processando',
                                                    'failed' => 'Falhou',
                                                    'pending' => 'Pendente',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $statusClasses[$log->status] ?? $statusClasses['pending'] }}">
                                                {{ $statusLabel[$log->status] ?? $log->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="p-2 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors text-slate-400 hover:text-blue-600">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center opacity-30">
                                                <i data-lucide="inbox" class="w-12 h-12 mb-4"></i>
                                                <p class="text-slate-500 font-medium">Nenhuma importação encontrada.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
