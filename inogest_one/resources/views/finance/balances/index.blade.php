@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Controle de Saldo Principal (Banco)</h1>
        <p class="mt-1 text-sm text-gray-500">Gerencie e acompanhe o saldo do seu projeto</p>
    </div>

    {{-- Current Balance Card --}}
    @if($currentBalance)
    <div class="mb-6 bg-white rounded-lg shadow border border-blue-200 overflow-hidden">
        <div class="bg-blue-600 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">Saldo Atual</h2>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <p class="text-sm font-medium text-gray-500">Valor</p>
                <p class="mt-1 text-2xl font-bold text-blue-700">
                    {{ number_format($currentBalance->balance, 2, ',', '.') }} Kz
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Período</p>
                <p class="mt-1 text-lg text-gray-900">
                    {{ \Carbon\Carbon::parse($currentBalance->period_start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($currentBalance->period_end)->format('d/m/Y') }}
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Estado</p>
                <p class="mt-1">
                    @if($currentBalance->status === 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            Ativo
                        </span>
                    @elseif($currentBalance->status === 'locked')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            Bloqueado
                        </span>
                    @elseif($currentBalance->status === 'overdrawn')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            Negativo
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            {{ ucfirst($currentBalance->status) }}
                        </span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    @endif

    {{-- Quick Deposit Form --}}
    <div class="mb-6 bg-white rounded-lg shadow border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-900">Depósito Rápido</h2>
        </div>
        <form action="{{ route('finance.balances.deposit') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                {{-- Amount --}}
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Valor (Kz)</label>
                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        step="0.01"
                        min="0.01"
                        required
                        placeholder="0,00"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    >
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <input
                        type="text"
                        name="description"
                        id="description"
                        required
                        placeholder="Ex: Depósito inicial"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    >
                </div>

                {{-- Payment Method --}}
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Método de Pagamento</label>
                    <select
                        name="payment_method"
                        id="payment_method"
                        required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    >
                        <option value="">Selecione...</option>
                        <option value="multicaixa">Multicaixa</option>
                        <option value="transferencia">Transferência</option>
                        <option value="numerario">Numerário</option>
                    </select>
                </div>

                {{-- Voucher File --}}
                <div>
                    <label for="voucher" class="block text-sm font-medium text-gray-700 mb-1">Comprovativo</label>
                    <input
                        type="file"
                        name="voucher"
                        id="voucher"
                        accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-md"
                    >
                </div>

                {{-- Submit Button --}}
                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Depositar
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Balance History Table --}}
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-900">Histórico de Saldos por Período</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Período</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Saldo Inicial</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-green-600 uppercase tracking-wider">Depósitos</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-red-600 uppercase tracking-wider">Despesas</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Saldo Atual</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($balances as $balance)
                    <tr class="hover:bg-gray-50">
                        {{-- Period --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($balance->period_start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($balance->period_end)->format('d/m/Y') }}
                        </td>

                        {{-- Initial Balance --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-gray-900">
                            {{ number_format($balance->initial_balance ?? 0, 2, ',', '.') }} Kz
                        </td>

                        {{-- Deposits --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-green-600">
                            {{ number_format($balance->total_deposits ?? 0, 2, ',', '.') }} Kz
                        </td>

                        {{-- Expenses --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-red-600">
                            {{ number_format($balance->total_expenses ?? 0, 2, ',', '.') }} Kz
                        </td>

                        {{-- Current Balance --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold {{ ($balance->balance ?? 0) < 0 ? 'text-red-700' : 'text-blue-700' }}">
                            {{ number_format($balance->balance, 2, ',', '.') }} Kz
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($balance->status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Ativo
                                </span>
                            @elseif($balance->status === 'locked')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Bloqueado
                                </span>
                            @elseif($balance->status === 'overdrawn')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Negativo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($balance->status) }}
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            @if($balance->status !== 'locked')
                            <form action="{{ route('finance.balances.lock', $balance->id) }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    onclick="return confirm('Tem certeza que deseja bloquear este período? Esta ação não pode ser desfeita.')"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                    title="Bloquear período"
                                >
                                    <svg class="-ml-0.5 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                    Bloquear
                                </button>
                            </form>
                            @else
                            <span class="inline-flex items-center text-xs text-gray-500">
                                <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                Bloqueado
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                            </svg>
                            <p class="mt-2 text-sm">Nenhum registro de saldo encontrado</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($balances->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $balances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
