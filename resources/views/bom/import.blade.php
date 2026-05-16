@extends('layouts.app')

@section('title', 'Importar Fichas Técnicas')
@section('header', 'Produção & Vendas')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('bom.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
        <i data-lucide="arrow-left" class="w-6 h-6"></i>
    </a>
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Importar Fichas Técnicas</h1>
        <p class="text-slate-500 font-medium">Carregue múltiplas receitas via Excel ou CSV de forma massiva.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Formulário de Upload --}}
    <div class="lg:col-span-2">
        <form action="{{ route('bom.import') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            @csrf
            <div class="p-8 space-y-6">
                {{-- Área de Destino --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Área de Produção Destino</label>
                    <select name="area_id" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                        <option value="">Geral (Sem área específica)</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-slate-400 font-medium italic">* Todas as receitas no ficheiro serão atribuídas a esta área.</p>
                </div>

                {{-- Dropzone / File Input --}}
                <div class="relative group">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Ficheiro Excel ou CSV</label>
                    <div class="relative flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-3xl p-12 group-hover:border-accent transition-all bg-slate-50/50">
                        <i data-lucide="upload-cloud" class="w-12 h-12 text-slate-300 group-hover:text-accent transition-all mb-4"></i>
                        <p class="text-slate-600 font-bold mb-1">Arraste o ficheiro ou clique para selecionar</p>
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-widest">XLSX, XLS ou CSV suportados</p>
                        <input type="file" name="file" required class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                    @error('file') <p class="text-rose-500 text-xs font-bold mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-4">
                <button type="submit" class="bg-accent text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all flex items-center gap-2">
                    <i data-lucide="check" class="w-5 h-5"></i>
                    Processar Importação
                </button>
            </div>
        </form>
    </div>

    {{-- Instruções e Modelo --}}
    <div class="space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm">
            <h3 class="text-lg font-black text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5 text-accent"></i>
                Instruções do Modelo
            </h3>
            <ul class="space-y-4">
                <li class="flex gap-3">
                    <div class="w-6 h-6 rounded-full bg-accent/10 text-accent flex-shrink-0 flex items-center justify-center text-xs font-black">1</div>
                    <p class="text-sm text-slate-600 font-medium">Mantenha os cabeçalhos na primeira linha exatamente como no modelo.</p>
                </li>
                <li class="flex gap-3">
                    <div class="w-6 h-6 rounded-full bg-accent/10 text-accent flex-shrink-0 flex items-center justify-center text-xs font-black">2</div>
                    <p class="text-sm text-slate-600 font-medium">Para receitas com vários itens, repita o <b>nome_do_prato</b> em cada linha do ingrediente.</p>
                </li>
                <li class="flex gap-3">
                    <div class="w-6 h-6 rounded-full bg-accent/10 text-accent flex-shrink-0 flex items-center justify-center text-xs font-black">3</div>
                    <p class="text-sm text-slate-600 font-medium">O <b>ingrediente</b> deve preferencialmente coincidir com o nome no seu stock.</p>
                </li>
            </ul>

            <div class="mt-8 pt-8 border-t border-slate-100">
                <a href="{{ route('bom.template') }}" class="w-full py-4 px-6 bg-slate-900 text-white rounded-2xl font-black text-center flex items-center justify-center gap-2 hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    Download do Modelo .XLSX
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
