@extends('layouts.app')

@section('title', 'Novo Caixa Físico')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('cash-boxes.index') }}" class="text-sm font-bold text-slate-500 hover:text-accent flex items-center transition-colors mb-4 group">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Voltar à Gestão de Caixas
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Criar Novo Caixa Físico</h1>
        <p class="text-slate-500 mt-1">Configure um novo ponto de numerário para a sua empresa.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <form action="{{ route('cash-boxes.store') }}" method="POST" class="p-10 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Nome do Caixa --}}
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Nome do Caixa (Ex: Recepção, Bar, Principal)</label>
                    <div class="relative group">
                        <input type="text" name="name" required value="{{ old('name') }}"
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all outline-none font-bold text-slate-700 bg-slate-50 group-hover:bg-white"
                               placeholder="Ex: Caixa do Restaurante">
                        <i data-lucide="wallet" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-hover:text-accent transition-colors"></i>
                    </div>
                    @error('name') <p class="mt-2 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                {{-- Moeda --}}
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Moeda de Operação</label>
                    <div class="relative group">
                        <select name="currency" required
                                class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all outline-none font-bold text-slate-700 bg-slate-50 group-hover:bg-white appearance-none">
                            <option value="AKZ" selected>AKZ - Kwanza Angolano</option>
                            <option value="EUR">EUR - Euro</option>
                            <option value="USD">USD - Dólar Americano</option>
                        </select>
                        <i data-lucide="banknote" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-hover:text-accent transition-colors"></i>
                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Saldo de Abertura --}}
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Saldo de Abertura (Físico Actual)</label>
                    <div class="relative group">
                        <input type="number" step="0.01" name="opening_balance" required value="{{ old('opening_balance', 0) }}"
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all outline-none font-black text-2xl text-slate-900 bg-slate-50 group-hover:bg-white"
                               placeholder="0,00">
                        <i data-lucide="coins" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-hover:text-accent transition-colors"></i>
                    </div>
                    @error('opening_balance') <p class="mt-2 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Notas --}}
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Observações Adicionais (Opcional)</label>
                <div class="relative group">
                    <textarea name="notes" rows="3"
                              class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all outline-none font-bold text-slate-700 bg-slate-50 group-hover:bg-white">{{ old('notes') }}</textarea>
                    <i data-lucide="sticky-note" class="absolute left-4 top-4 text-slate-400 w-5 h-5 group-hover:text-accent transition-colors"></i>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-accent hover:bg-blue-700 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-accent/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Criar e Inicializar Caixa
                </button>
                <a href="{{ route('cash-boxes.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-4 px-8 rounded-2xl transition-all text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    {{-- Dica de Segurança --}}
    <div class="mt-8 bg-amber-50 border border-amber-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm">
        <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i data-lucide="shield-alert" class="text-amber-600 w-6 h-6"></i>
        </div>
        <div>
            <h4 class="text-sm font-black text-amber-900 uppercase tracking-tight">Dica de Segurança Operacional</h4>
            <p class="text-sm text-amber-700 mt-1">Ao abrir um novo caixa, certifique-se de que o valor contado fisicamente corresponde exatamente ao saldo de abertura registado. Todas as movimentações futuras serão auditadas automaticamente.</p>
        </div>
    </div>
</div>
@endsection
