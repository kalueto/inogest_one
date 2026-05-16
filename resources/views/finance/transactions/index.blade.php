@extends('layouts.app')

@section('title', 'Extrato Financeiro')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header with export button --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Extrato Financeiro</h1>
            <p class="mt-1 text-sm text-slate-500">Historico completo de transacoes financeiras</p>
        </div>
        <a href="{{ route('finance.transactions.export', request()->query()) }}"
           class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Exportar
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
        <form method="GET" action="{{ route('finance.transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4">
            {{-- Search description --}}
            <div class="xl:col-span-1">
                <label for="search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Descricao</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Pesquisar..."
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Type --}}
            <div>
                <label for="type" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Tipo</label>
                <select name="type" id="type"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todos</option>
                    <option value="IN" {{ request('type') === 'IN' ? 'selected' : '' }}>Entrada</option>
                    <option value="OUT" {{ request('type') === 'OUT' ? 'selected' : '' }}>Saida</option>
                </select>
            </div>

            {{-- Source --}}
            <div>
                <label for="source" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Fonte</label>
                <select name="source" id="source"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todas</option>
                    <option value="BALANCE" {{ request('source') === 'BALANCE' ? 'selected' : '' }}>Saldo</option>
                    <option value="CASH_BOX" {{ request('source') === 'CASH_BOX' ? 'selected' : '' }}>Caixa</option>
                </select>
            </div>

            {{-- Direction --}}
            <div>
                <label for="direction" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Direcao</label>
                <select name="direction" id="direction"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todas</option>
                    <option value="IN" {{ request('direction') === 'IN' ? 'selected' : '' }}>Entrada</option>
                    <option value="OUT" {{ request('direction') === 'OUT' ? 'selected' : '' }}>Saida</option>
                </select>
            </div>

            {{-- Date from --}}
            <div>
                <label for="date_from" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">De</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Date to --}}
            <div>
                <label for="date_to" class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Ate</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Submit --}}
            <div class="flex items-end">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    {{-- Stats summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center mr-4">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Entradas</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">
                    {{ number_format($stats['total_in'] ?? 0, 2, ',', '.') }} Kz
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Saidas</p>
                <p class="text-2xl font-bold text-red-700 mt-1">
                    {{ number_format($stats['total_out'] ?? 0, 2, ',', '.') }} Kz
                </p>
            </div>
        </div>
    </div>

    {{-- Transactions table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Data
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Tipo
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Fonte
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Descricao
                        </th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Valor
                        </th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Saldo Corrente
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Utilizador
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50 transition-colors">
                        {{-- Date --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                        </td>

                        {{-- Type badge --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $direction = $transaction->direction ?? ($transaction->amount >= 0 ? 'IN' : 'OUT');
                            @endphp
                            @if($direction === 'IN')
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">
                                    Entrada
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">
                                    Saida
                                </span>
                            @endif
                        </td>

                        {{-- Source --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $source = $transaction->source ?? '';
                            @endphp
                            @if($source === 'BALANCE')
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">
                                    Saldo
                                </span>
                            @elseif($source === 'CASH_BOX')
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800">
                                    Caixa
                                </span>
                            @else
                                <span class="text-sm text-slate-500">--</span>
                            @endif
                        </td>

                        {{-- Description --}}
                        <td class="px-6 py-4 text-sm text-slate-900 max-w-xs truncate">
                            {{ $transaction->description ?? '--' }}
                        </td>

                        {{-- Value with +/- sign --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right
                            {{ $direction === 'IN' ? 'text-emerald-600' : 'text-red-600' }}">
                            @if($direction === 'IN')
                                +{{ number_format(abs($transaction->amount ?? 0), 2, ',', '.') }} Kz
                            @else
                                -{{ number_format(abs($transaction->amount ?? 0), 2, ',', '.') }} Kz
                            @endif
                        </td>

                        {{-- Running balance --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-right text-slate-700">
                            {{ number_format($transaction->running_balance ?? 0, 2, ',', '.') }} Kz
                        </td>

                        {{-- User --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ $transaction->user->name ?? '--' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-lg font-semibold text-slate-400">Nenhuma transacao encontrada</p>
                                <p class="text-sm text-slate-400 mt-1">Tente ajustar os filtros aplicados</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
