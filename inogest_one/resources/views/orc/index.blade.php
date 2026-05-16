<x-app-layout>
    <x-slot name="header">INTELIGÊNCIA ARTIFICIAL - OCR</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-lg font-bold text-slate-800 mb-6 uppercase tracking-tight">Digitalizar Fatura</h3>
            
            <form action="{{ route('ocr.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-10 text-center hover:border-blue-400 transition-colors cursor-pointer group">
                    <input type="file" name="invoice" id="invoice" class="hidden" onchange="this.form.submit()">
                    <label for="invoice" class="cursor-pointer">
                        <svg class="w-12 h-12 mx-auto text-slate-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <p class="mt-4 text-slate-500 font-medium text-sm text-center">Clique ou arraste a imagem da fatura aqui</p>
                    </label>
                </div>
            </form>

            @if(isset($image))
                <div class="mt-8">
                    <p class="text-xs font-bold text-slate-400 mb-2 uppercase">Preview do Documento:</p>
                    <img src="{{ asset('storage/' . $image) }}" class="rounded-lg border shadow-sm w-full">
                </div>
            @endif
        </div>

        <div class="bg-slate-900 rounded-2xl shadow-xl p-8 text-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold uppercase tracking-widest text-blue-400">Análise Llama-3</h3>
                <span class="px-3 py-1 bg-blue-500/20 text-blue-400 rounded-full text-[10px] font-bold">LIVE AGENT</span>
            </div>

            @if(isset($data))
                <div class="space-y-6">
                    <pre class="bg-slate-800/50 p-6 rounded-xl border border-slate-700 text-emerald-400 font-mono text-sm overflow-x-auto">
                        {{ is_array($data) ? json_encode($data, JSON_PRETTY_PRINT) : $data }}
                    </pre>
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-blue-900/40">
                        CONFIRMAR E IMPORTAR STOCK
                    </button>
                </div>
            @else
                <div class="h-64 flex flex-col items-center justify-center text-slate-500">
                    <svg class="w-12 h-12 mb-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <p class="text-sm italic">Aguardando documento para processamento...</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>