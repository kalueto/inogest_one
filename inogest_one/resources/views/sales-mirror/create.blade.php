@extends('layouts.app')

@section('title', 'Importar Relatório de Vendas')
@section('header', 'Produção & Vendas')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('sales-mirror.index') }}"
       class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
        <i data-lucide="arrow-left" class="w-6 h-6"></i>
    </a>
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Importar Relatório de Vendas</h1>
        <p class="text-slate-500 font-medium">Carregue o ficheiro CSV exportado do seu software de faturação.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Formulário principal --}}
    <div class="lg:col-span-2">
        <form action="{{ route('sales-mirror.store') }}" method="POST" enctype="multipart/form-data"
              x-data="{ fileName: null, dragging: false }"
              class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            @csrf

            <div class="p-8 space-y-8">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Data das Vendas --}}
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                            Data do Relatório de Vendas
                        </label>
                        <input type="date" name="sale_date" value="{{ date('Y-m-d') }}"
                               class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all"
                               required>
                    </div>

                    {{-- Área de Produção --}}
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                            Área de Origem das Vendas
                        </label>
                        <select name="area_id" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                            <option value="">Selecione a área...</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Drop Zone --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                        Ficheiro CSV
                    </label>
                    <label
                        for="file-input"
                        class="block cursor-pointer rounded-[2rem] border-2 transition-all duration-200"
                        :class="dragging ? 'border-accent bg-accent/5 scale-[1.01]' : 'border-dashed border-slate-200 hover:border-accent hover:bg-slate-50'"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="dragging = false; $refs.fileInput.files = $event.dataTransfer.files; fileName = $event.dataTransfer.files[0]?.name">

                        <div class="flex flex-col items-center py-14 px-6 text-center">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4 transition-colors"
                                 :class="fileName ? 'bg-emerald-100' : 'bg-slate-100'">
                                <i :data-lucide="fileName ? 'file-check' : 'upload-cloud'"
                                   class="w-8 h-8 transition-colors"
                                   :class="fileName ? 'text-emerald-500' : 'text-slate-400'"></i>
                            </div>
                            <template x-if="!fileName">
                                <div>
                                    <p class="font-black text-slate-700 text-lg mb-1">Arraste o ficheiro CSV aqui</p>
                                    <p class="text-slate-400 font-medium text-sm mb-4">ou clique para selecionar</p>
                                    <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-black text-slate-500 uppercase tracking-widest">
                                        CSV • Máx. 5MB
                                    </span>
                                </div>
                            </template>
                            <template x-if="fileName">
                                <div>
                                    <p class="font-black text-emerald-600 text-lg mb-1" x-text="fileName"></p>
                                    <p class="text-slate-400 font-medium text-sm">Clique para substituir</p>
                                </div>
                            </template>
                        </div>
                    </label>
                    <input id="file-input" x-ref="fileInput" type="file" name="file"
                           accept=".csv,.txt" class="hidden"
                           @change="fileName = $event.target.files[0]?.name; lucide.createIcons()">
                    @error('file')
                        <p class="text-rose-500 text-xs font-bold mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                <button type="submit"
                        class="flex items-center gap-2 bg-accent text-white px-8 py-3.5 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all">
                    <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                    Processar Importação
                </button>
            </div>
        </form>
    </div>

    {{-- Painel de ajuda --}}
    <div class="space-y-6">

        {{-- Formato esperado --}}
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Formato do Ficheiro CSV</h3>
            <p class="text-sm text-slate-500 font-medium mb-4">O sistema detecta automaticamente o separador (<code class="bg-slate-100 px-1 rounded font-mono">,</code> ou <code class="bg-slate-100 px-1 rounded font-mono">;</code>) e aceita várias variações de nome de coluna.</p>

            <div class="bg-slate-900 rounded-2xl p-4 text-xs font-mono leading-relaxed overflow-x-auto">
                <div class="text-slate-400 mb-1"># Exemplo com vírgula:</div>
                <div class="text-emerald-400">produto,quantidade,valor_total</div>
                <div class="text-slate-300">Hamburguer Classic,15,45000</div>
                <div class="text-slate-300">Frango Grelhado,8,24000</div>
            </div>
        </div>

        {{-- Colunas aceites --}}
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Nomes de Coluna Aceites</h3>
            <div class="space-y-3">
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Produto</span>
                    <div class="flex flex-wrap gap-1">
                        @foreach(['produto','product','descricao','description','item','artigo'] as $col)
                            <code class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg text-xs font-mono">{{ $col }}</code>
                        @endforeach
                    </div>
                </div>
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Quantidade</span>
                    <div class="flex flex-wrap gap-1">
                        @foreach(['quantidade','qty','qtd','quantity','quant'] as $col)
                            <code class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg text-xs font-mono">{{ $col }}</code>
                        @endforeach
                    </div>
                </div>
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Valor Total</span>
                    <div class="flex flex-wrap gap-1">
                        @foreach(['valor_total','total','valor','amount','preco','price'] as $col)
                            <code class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg text-xs font-mono">{{ $col }}</code>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Fluxo de negócio --}}
        <div class="bg-gradient-to-br from-accent to-blue-700 rounded-3xl p-8 text-white">
            <h3 class="text-xs font-black text-white/60 uppercase tracking-widest mb-4">Como Funciona</h3>
            <div class="space-y-4 text-sm">
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 text-[10px] font-black">1</div>
                    <p class="font-medium text-white/90">Exporte o relatório de vendas diário do seu POS/software de faturação em CSV.</p>
                </div>
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 text-[10px] font-black">2</div>
                    <p class="font-medium text-white/90">Importe aqui. O sistema liga automaticamente cada produto vendido à sua Ficha Técnica (BOM).</p>
                </div>
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 text-[10px] font-black">3</div>
                    <p class="font-medium text-white/90">Ao fechar o turno, os ingredientes de cada prato vendido são abatidos automaticamente do stock da área de produção.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
