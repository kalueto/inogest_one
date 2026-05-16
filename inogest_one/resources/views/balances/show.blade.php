@extends('layouts.app')

@section('title', 'Histórico da Conta')

@section('header', 'Extrato de Conta')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('balances.index') }}" class="p-2 bg-white rounded-xl border border-slate-200 text-slate-400 hover:text-slate-900 transition-all">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $balance->name }}</h1>
            <p class="text-sm text-slate-500 font-medium">{{ $balance->getTypeLabel() }} · {{ $balance->bank_name }}</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-10 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Saldo Atualizado</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $balance->formatted_balance }}</h3>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500 font-bold uppercase tracking-tighter">Estado da Conta</p>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold mt-2">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                    Ativa
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Data</th>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Descrição</th>
                        <th class="px-8 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Referência</th>
                        <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Valor</th>
                        <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Saldo Após</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $tx)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-sm font-bold text-slate-900 block">{{ $tx->created_at->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $tx->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $tx->type === 'credit' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                    <i data-lucide="{{ $tx->type === 'credit' ? 'arrow-down-left' : 'arrow-up-right' }}" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-slate-700 block">{{ $tx->description }}</span>
                                    <span class="text-[10px] text-slate-400 uppercase font-black">{{ $tx->getTypeLabel() }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded text-[10px] font-bold">{{ $tx->reference ?? '---' }}</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <span class="text-sm font-black {{ $tx->type === 'credit' ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $tx->type === 'credit' ? '+' : '-' }} {{ number_format($tx->amount, 2, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right font-mono text-sm font-bold text-slate-400">
                            {{ number_format($tx->balance_after, 2, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <i data-lucide="inbox" class="w-12 h-12 text-slate-200 mx-auto mb-4"></i>
                            <p class="text-slate-400 font-bold">Sem movimentos registados.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-8 bg-slate-50 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
