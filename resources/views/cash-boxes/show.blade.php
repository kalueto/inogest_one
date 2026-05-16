@extends('layouts.app')

@section('title', 'Detalhes do Caixa: ' . $cashBox->name)

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <a href="{{ route('cash-boxes.index') }}" class="text-xs font-bold text-slate-500 hover:text-accent flex items-center transition-colors mb-3 uppercase tracking-widest group">
                <i data-lucide="arrow-left" class="w-3 h-3 mr-2 transition-transform group-hover:-translate-x-1"></i>
                Gestão de Caixas
            </a>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $cashBox->name }}</h1>
            <div class="flex items-center gap-3 mt-2">
                <span class="px-3 py-1 bg-slate-200 text-slate-700 text-[10px] font-black rounded-full uppercase tracking-widest">
                    {{ $cashBox->currency }}
                </span>
                <span class="text-slate-400 text-sm font-medium italic">Criado em {{ $cashBox->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        <div class="flex gap-3">
            <button onclick="openModal('depositModal')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-black py-3 px-6 rounded-2xl shadow-lg shadow-emerald-200 transition-all flex items-center gap-2 active:scale-95">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Registar Entrada
            </button>
            <button onclick="openModal('withdrawModal')" class="bg-rose-500 hover:bg-rose-600 text-white font-black py-3 px-6 rounded-2xl shadow-lg shadow-rose-200 transition-all flex items-center gap-2 active:scale-95">
                <i data-lucide="minus-circle" class="w-5 h-5"></i>
                Registar Saída
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex flex-col justify-center">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Saldo Actual Disponível</p>
            <h3 class="text-4xl font-black text-slate-900">{{ number_format($cashBox->current_balance, 2, ',', '.') }} <span class="text-slate-400 text-lg">{{ $cashBox->currency }}</span></h3>
        </div>
        <div class="bg-slate-900 p-8 rounded-3xl shadow-xl flex flex-col justify-center relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                <i data-lucide="trending-up" class="w-24 h-24 text-white"></i>
            </div>
            <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Total de Entradas</p>
            <h3 class="text-3xl font-black text-emerald-400">+ {{ number_format($cashBox->transactions()->where('type', 'credit')->sum('amount'), 2, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex flex-col justify-center">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Total de Saídas</p>
            <h3 class="text-3xl font-black text-rose-500">- {{ number_format($cashBox->transactions()->where('type', 'debit')->sum('amount'), 2, ',', '.') }}</h3>
        </div>
    </div>

    {{-- Transações --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Histórico de Movimentações (Extrato)</h3>
            <div class="text-xs font-bold text-slate-400">Exibindo as últimas {{ $transactions->count() }} transações</div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-4">Data/Hora</th>
                        <th class="px-8 py-4">Descrição</th>
                        <th class="px-8 py-4">Referência</th>
                        <th class="px-8 py-4 text-right">Valor</th>
                        <th class="px-8 py-4 text-right">Saldo Final</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-8 py-5">
                            <p class="text-xs font-bold text-slate-900">{{ $transaction->created_at->format('d/m/Y') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $transaction->created_at->format('H:i') }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-sm font-bold text-slate-700">{{ $transaction->description }}</span>
                        </td>
                        <td class="px-8 py-5 text-xs text-slate-500 font-medium">
                            {{ $transaction->reference ?? '---' }}
                        </td>
                        <td class="px-8 py-5 text-right font-black {{ $transaction->type === 'credit' ? 'text-emerald-500' : 'text-rose-500' }}">
                            {{ $transaction->type === 'credit' ? '+' : '-' }} {{ number_format($transaction->amount, 2, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 text-right text-sm font-bold text-slate-900">
                            {{ number_format($transaction->balance_after, 2, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center text-slate-400 italic">Nenhuma transação registada neste caixa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="p-6 border-t border-slate-100 bg-slate-50/30">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modais --}}
<div id="depositModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <form action="{{ route('cash-boxes.receive', $cashBox) }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-black text-slate-900">Registar Entrada</h3>
                    <button type="button" onclick="closeModal('depositModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Valor da Entrada ({{ $cashBox->currency }})</label>
                    <input type="number" step="0.01" name="amount" required class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 font-black text-2xl">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Motivo / Descrição</label>
                    <input type="text" name="description" required class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" placeholder="Ex: Reforço de Caixa">
                </div>
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-emerald-200 transition-all">Confirmar Entrada</button>
            </form>
        </div>
    </div>
</div>

<div id="withdrawModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <form action="{{ route('cash-boxes.withdraw', $cashBox) }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-black text-slate-900 text-rose-600">Registar Saída</h3>
                    <button type="button" onclick="closeModal('withdrawModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-6 h-6"></i></button>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Valor da Saída ({{ $cashBox->currency }})</label>
                    <input type="number" step="0.01" name="amount" required class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 font-black text-2xl text-rose-600">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Motivo / Descrição</label>
                    <input type="text" name="description" required class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" placeholder="Ex: Pagamento Diversos">
                </div>
                <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-rose-200 transition-all">Confirmar Saída</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endsection
