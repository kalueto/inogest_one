@extends('layouts.app')

@section('title', 'Dashboard Financeiro')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-6">

        {{-- HEADER --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Financeiro</h1>
            <p class="text-gray-500 mt-2">Visão geral das operações financeiras</p>
        </div>

        {{-- SUMMARY --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-600">
                <p class="text-sm text-gray-500 uppercase">Saldo Principal</p>
                <h2 class="text-3xl font-bold text-blue-700 mt-2">
                    {{ number_format($balance ?? 0, 2, ',', '.') }} Kz
                </h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-600">
                <p class="text-sm text-gray-500 uppercase">Caixa</p>
                <h2 class="text-3xl font-bold text-green-700 mt-2">
                    {{ number_format($cashBox ?? 0, 2, ',', '.') }} Kz
                </h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-purple-600">
                <p class="text-sm text-gray-500 uppercase">Total</p>
                <h2 class="text-3xl font-bold text-purple-700 mt-2">
                    {{ number_format($total ?? 0, 2, ',', '.') }} Kz
                </h2>
            </div>
        </div>

        {{-- ALERTAS --}}
        @if(!empty($alerts))
            <div class="mb-8 space-y-3">
                @foreach($alerts as $alert)
                    <div class="p-4 rounded-lg border-l-4 
                        {{ $alert['type'] === 'danger' ? 'bg-red-50 border-red-500' : 'bg-yellow-50 border-yellow-500' }}">
                        <p class="text-sm font-medium text-gray-800">
                            {{ $alert['message'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- ESTATÍSTICAS --}}
        <div class="bg-white rounded-xl shadow p-6 mb-10">
            <h3 class="text-lg font-semibold mb-6">Estatísticas do Mês</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

                <div>
                    <p class="text-xs text-gray-500 uppercase">Depósitos</p>
                    <p class="text-xl font-bold text-blue-600">
                        {{ number_format($monthlyStats['deposits'] ?? 0, 2, ',', '.') }} Kz
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase">Pagamentos</p>
                    <p class="text-xl font-bold text-green-600">
                        {{ number_format($monthlyStats['invoice_payments'] ?? 0, 2, ',', '.') }} Kz
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase">Compras</p>
                    <p class="text-xl font-bold text-yellow-600">
                        {{ number_format($monthlyStats['cash_purchases'] ?? 0, 2, ',', '.') }} Kz
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase">Reforços</p>
                    <p class="text-xl font-bold text-indigo-600">
                        {{ number_format($monthlyStats['refills'] ?? 0, 2, ',', '.') }} Kz
                    </p>
                </div>

            </div>
        </div>

        {{-- TRANSAÇÕES --}}
        <div class="bg-white rounded-xl shadow">
            <div class="p-6 border-b flex justify-between">
                <h3 class="text-lg font-semibold">Transações Recentes</h3>
                <a href="{{ route('finance.transactions.index') }}" class="text-blue-600 text-sm">
                    Ver todas →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 text-left">Data</th>
                            <th class="px-6 py-3 text-left">Descrição</th>
                            <th class="px-6 py-3 text-right">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $t)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-6 py-4">
                                {{ optional($t->transaction_date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $t->description }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold
                                {{ $t->direction === 'IN' ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($t->amount, 2, ',', '.') }} Kz
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-6 text-gray-400">
                                Sem transações
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection