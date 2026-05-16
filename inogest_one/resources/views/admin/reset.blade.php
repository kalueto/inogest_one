@extends('layouts.app')

@section('title', 'Módulo de Reset Seguro')
@section('header', 'Configurações Avançadas / Super Admin')

@section('content')
<div class="max-w-4xl mx-auto pb-20">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight uppercase">Módulo de Reset de Dados</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Limpeza granular de dados operacionais por empresa. Use com extrema cautela.</p>
    </div>

    @if(session('success'))
    <div class="mb-8 p-6 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 rounded-3xl flex items-center gap-4 shadow-sm animate-in fade-in zoom-in duration-300">
        <i data-lucide="check-circle" class="w-6 h-6"></i>
        <span class="font-bold text-sm tracking-tight">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-8 p-6 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 text-rose-700 dark:text-rose-400 rounded-3xl flex items-center gap-4 shadow-sm animate-in fade-in zoom-in duration-300">
        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
        <span class="font-bold text-sm tracking-tight">{{ session('error') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ 
        showModal: false, 
        currentModule: '', 
        currentTitle: '', 
        currentRoute: '', 
        openReset(module, title, route) {
            this.currentModule = module;
            this.currentTitle = title;
            this.currentRoute = route;
            this.showModal = true;
        }
    }">
        
        {{-- Módulo de Estoque --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-sm hover:border-accent transition-all group">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/20 rounded-2xl flex items-center justify-center text-blue-600 dark:text-blue-400 transition-all">
                    <i data-lucide="package" class="w-7 h-7"></i>
                </div>
                <span class="text-[9px] font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-3 py-1 rounded-lg uppercase tracking-[0.2em]">Produtos</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Reset de Estoque</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-8 leading-relaxed">Remove todos os produtos, lotes e movimentações vinculadas.</p>
            <button @click="openReset('stock', 'Reset de Estoque', '{{ route('admin.reset.module', 'stock') }}')" class="w-full py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 transition-all flex items-center justify-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Executar Limpeza
            </button>
        </div>

        {{-- Módulo de Movimentações --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-sm hover:border-amber-500 transition-all group">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-amber-50 dark:bg-amber-900/20 rounded-2xl flex items-center justify-center text-amber-600 dark:text-amber-400 transition-all">
                    <i data-lucide="history" class="w-7 h-7"></i>
                </div>
                <span class="text-[9px] font-bold bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 px-3 py-1 rounded-lg uppercase tracking-[0.2em]">Histórico</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Reset de Movimentações</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-8 leading-relaxed">Limpa apenas o histórico de entradas e saídas (auditoria mantida).</p>
            <button @click="openReset('movements', 'Reset de Movimentações', '{{ route('admin.reset.module', 'movements') }}')" class="w-full py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 transition-all flex items-center justify-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Executar Limpeza
            </button>
        </div>

        {{-- Módulo de Balanços --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-sm hover:border-emerald-500 transition-all group">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 transition-all">
                    <i data-lucide="landmark" class="w-7 h-7"></i>
                </div>
                <span class="text-[9px] font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 px-3 py-1 rounded-lg uppercase tracking-[0.2em]">Financeiro</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Reset de Balanços</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-8 leading-relaxed">Remove balanços diários e todas as transações financeiras.</p>
            <button @click="openReset('balances', 'Reset de Balanços', '{{ route('admin.reset.module', 'balances') }}')" class="w-full py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 transition-all flex items-center justify-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Executar Limpeza
            </button>
        </div>

        {{-- Módulo de Caixa (CashBox) --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-sm hover:border-orange-500 transition-all group">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-orange-50 dark:bg-orange-900/20 rounded-2xl flex items-center justify-center text-orange-600 dark:text-orange-400 transition-all">
                    <i data-lucide="wallet" class="w-7 h-7"></i>
                </div>
                <span class="text-[9px] font-bold bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 px-3 py-1 rounded-lg uppercase tracking-[0.2em]">Tesouraria</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Reset de Caixa</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-8 leading-relaxed">Limpa todas as entradas e saídas de dinheiro vivo (informal).</p>
            <button @click="openReset('cashbox', 'Reset de Caixa', '{{ route('admin.reset.module', 'cashbox') }}')" class="w-full py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 transition-all flex items-center justify-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Executar Limpeza
            </button>
        </div>

        {{-- Módulo de Faturas --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-sm hover:border-indigo-500 transition-all group">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl flex items-center justify-center text-indigo-600 dark:text-indigo-400 transition-all">
                    <i data-lucide="file-text" class="w-7 h-7"></i>
                </div>
                <span class="text-[9px] font-bold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-lg uppercase tracking-[0.2em]">Documentos</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Reset de Faturas</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-8 leading-relaxed">Remove faturas de entrada e itens de compra.</p>
            <button @click="openReset('invoices', 'Reset de Faturas', '{{ route('admin.reset.module', 'invoices') }}')" class="w-full py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 transition-all flex items-center justify-center gap-2">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Executar Limpeza
            </button>
        </div>

        {{-- Reset Global --}}
        <div class="md:col-span-2 bg-rose-50 dark:bg-rose-900/10 p-10 rounded-[2.5rem] border border-rose-100 dark:border-rose-900/30 shadow-sm group mt-6">
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div class="w-20 h-20 bg-rose-600 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-rose-200 dark:shadow-none">
                    <i data-lucide="alert-octagon" class="w-10 h-10"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-rose-900 dark:text-rose-500 tracking-tight">Reset Global da Empresa</h3>
                    <p class="text-rose-700/70 dark:text-rose-400/60 font-semibold mt-1">Apaga TODOS os dados operacionais. Esta ação é irreversível.</p>
                </div>
                <button @click="openReset('all', 'RESET GLOBAL DA EMPRESA', '{{ route('admin.reset.all') }}')" class="px-10 py-5 bg-rose-600 text-white font-bold rounded-2xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-200 dark:shadow-none flex items-center gap-3 uppercase text-xs tracking-widest">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                    EXECUTAR RESET TOTAL
                </button>
            </div>
        </div>

        {{-- Modal de Confirmação --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-300">
            <div @click.away="showModal = false" class="bg-white dark:bg-slate-900 w-full max-w-md rounded-[2.5rem] shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden animate-in zoom-in duration-300">
                <div class="p-10 text-center">
                    <div class="w-16 h-16 bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-2xl flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="alert-triangle" class="w-8 h-8"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3" x-text="currentTitle"></h4>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-10 leading-relaxed font-medium">Você está prestes a apagar permanentemente os dados. Para continuar, selecione a empresa e digite a frase de confirmação.</p>

                    <form :action="currentRoute" method="POST" class="space-y-6">
                        @csrf
                        <div class="text-left space-y-2">
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest ml-1">Empresa</label>
                            <select name="company_id" required class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-accent transition-all text-sm font-bold text-slate-900 dark:text-white">
                                <option value="">Escolha uma empresa...</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="text-left space-y-2">
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest ml-1">Confirmação</label>
                            <input type="text" name="confirmation" required placeholder='Digite "CONFIRMAR RESET"' class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-rose-500 transition-all text-sm font-bold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="button" @click="showModal = false" class="flex-1 py-4 text-slate-400 font-bold text-[10px] uppercase tracking-widest hover:text-slate-600 transition-all">Cancelar</button>
                            <button type="submit" class="flex-1 py-4 bg-rose-600 text-white font-bold rounded-2xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-600/20 uppercase text-[10px] tracking-widest">Confirmar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
