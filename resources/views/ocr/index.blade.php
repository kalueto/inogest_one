@extends('layouts.app')
@section('title', 'Inteligência Artificial - OCR')

@section('content')
<div class="space-y-10 animate-in fade-in duration-500">
    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Digitalização Inteligente</h1>
            <p class="text-slate-500 font-medium mt-1">Processamento de faturas via Llama-3 AI</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">IA Activa & Pronta</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        {{-- Upload Section --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 space-y-8">
            <div class="flex items-center gap-3 border-b border-slate-50 pb-6">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <i data-lucide="scan" class="w-5 h-5"></i>
                </div>
                <h3 class="text-xl font-medium text-slate-900 tracking-tight">Captura de Documento</h3>
            </div>
            
            <form action="{{ route('ocr.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="border-2 border-dashed border-slate-200 rounded-3xl p-12 text-center hover:border-blue-400 hover:bg-blue-50/30 transition-all cursor-pointer group relative overflow-hidden">
                    <input type="file" name="invoice" id="invoice" class="absolute inset-0 opacity-0 cursor-pointer z-10" onchange="this.form.submit()">
                    <div class="relative z-0">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-blue-100 transition-all duration-500">
                            <i data-lucide="upload-cloud" class="w-8 h-8 text-slate-300 group-hover:text-blue-600 transition-colors"></i>
                        </div>
                        <p class="text-slate-900 font-medium tracking-tight">Clique para carregar ou arraste o ficheiro</p>
                        <p class="mt-1 text-slate-400 text-xs font-medium uppercase tracking-widest">Suporta PNG, JPG (Máx 4MB)</p>
                    </div>
                </div>
            </form>

            @if(isset($image))
                <div class="space-y-4 pt-4">
                    <div class="flex items-center justify-between">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Preview do Documento</label>
                        <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest bg-emerald-50 px-2 py-1 rounded-md">Carregado</span>
                    </div>
                    <div class="rounded-3xl border border-slate-200 overflow-hidden shadow-2xl shadow-slate-100 group">
                        <img src="{{ asset('storage/' . $image) }}" class="w-full group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
            @endif
        </div>

        {{-- AI Analysis Section --}}
        <div class="bg-slate-900 rounded-3xl shadow-2xl p-8 text-white space-y-8 relative overflow-hidden flex flex-col min-h-[500px]">
            {{-- Decorative AI effect --}}
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
            
            <div class="flex items-center justify-between relative z-10 border-b border-white/5 pb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20">
                        <i data-lucide="cpu" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xl font-medium tracking-tight text-white">Análise Llama-3</h3>
                </div>
                <div class="flex items-center gap-2 px-3 py-1 bg-emerald-500/10 text-emerald-400 rounded-full border border-emerald-500/20">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-widest">Live Processing</span>
                </div>
            </div>

            @if(isset($data))
                <div class="space-y-8 flex-1 flex flex-col relative z-10">
                    <div class="flex-1">
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 block ml-1">Dados Extraídos em JSON</label>
                        <div class="bg-slate-800/50 p-8 rounded-3xl border border-white/5 font-mono text-sm overflow-x-auto text-emerald-400 custom-scrollbar">
                            <pre class="leading-relaxed">{{ is_array($data) ? json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $data }}</pre>
                        </div>
                    </div>

                    <div class="pt-6">
                        <x-button type="button" variant="primary" size="lg" rounded="xl" class="w-full py-5 text-sm uppercase tracking-widest shadow-2xl shadow-blue-900/40">
                            <x-slot:icon><i data-lucide="check-circle" class="w-5 h-5"></i></x-slot:icon>
                            Confirmar & Importar para o Inventário
                        </x-button>
                    </div>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center space-y-6 relative z-10">
                    <div class="w-20 h-20 rounded-full bg-slate-800 flex items-center justify-center border border-white/5">
                        <i data-lucide="refresh-cw" class="w-10 h-10 text-slate-600 animate-spin-slow"></i>
                    </div>
                    <div class="space-y-2">
                        <p class="text-lg font-medium text-white tracking-tight">Aguardando Documento</p>
                        <p class="text-slate-500 text-sm max-w-[240px] leading-relaxed">Carregue uma fatura à esquerda para iniciar o processamento neuronal.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.02); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    .animate-spin-slow { animation: spin 8s linear infinite; }
</style>
@endsection