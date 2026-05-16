@extends('layouts.app')

@section('title', 'Dashboard de Consolidação')
@section('header', 'Logística & Compras')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Planos de Compra</h1>
        <p class="text-slate-500 font-medium">Consolide os pedidos das áreas num plano de aquisição global.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('purchase-plans.index') }}" class="px-6 py-3 bg-white border border-slate-100 rounded-2xl font-black text-slate-600 hover:text-accent transition-all shadow-sm flex items-center gap-2">
            <i data-lucide="list" class="w-5 h-5"></i>
            Ver Todos os Planos
        </a>
    </div>
</div>

{{-- Estatísticas Rápidas --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 mb-4">
            <i data-lucide="clipboard-check" class="w-6 h-6"></i>
        </div>
        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Pedidos Validados</p>
        <p class="text-3xl font-black text-slate-900">{{ $validatedCount }}</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-4">
            <i data-lucide="banknote" class="w-6 h-6"></i>
        </div>
        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total Estimado</p>
        <p class="text-2xl font-black text-slate-900">{{ number_format($totalEstimado, 2, ',', '.') }} <span class="text-sm font-bold text-slate-400">Kz</span></p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600 mb-4">
            <i data-lucide="layers" class="w-6 h-6"></i>
        </div>
        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Áreas Ativas</p>
        <p class="text-3xl font-black text-slate-900">{{ $areaCount }}</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mb-4">
            <i data-lucide="wallet" class="w-6 h-6"></i>
        </div>
        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Saldo em Caixa</p>
        <p class="text-2xl font-black text-slate-900">{{ $cashBalance ? number_format($cashBalance, 2, ',', '.') : '0,00' }} <span class="text-sm font-bold text-slate-400">Kz</span></p>
    </div>
</div>

@if($requestsByArea->isEmpty())
    <div class="bg-white rounded-3xl border border-slate-100 p-20 text-center shadow-sm">
        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="check-circle-2" class="w-12 h-12 text-slate-300"></i>
        </div>
        <h3 class="text-xl font-black text-slate-900 mb-2">Tudo em Dia!</h3>
        <p class="text-slate-500 font-medium">Não existem novos pedidos validados a aguardar consolidação.</p>
    </div>
@else
    <form action="{{ route('purchase-plans.consolidate') }}" method="POST">
        @csrf
        <div class="space-y-8">
            @foreach($requestsByArea as $areaName => $requests)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-8 py-5 bg-slate-50/50 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" class="w-5 h-5 rounded-lg border-slate-300 text-accent focus:ring-accent transition-all cursor-pointer" onchange="toggleAreaRequests('{{ Str::slug($areaName) }}', this.checked)">
                            <h2 class="text-lg font-black text-slate-900 tracking-tight">{{ $areaName }}</h2>
                        </div>
                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ count($requests) }} Pedidos</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-white border-b border-slate-50">
                                    <th class="px-8 py-4 text-left w-12"></th>
                                    <th class="px-4 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Código</th>
                                    <th class="px-4 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Solicitante</th>
                                    <th class="px-4 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Data</th>
                                    <th class="px-4 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Prioridade</th>
                                    <th class="px-4 py-4 text-right text-xs font-black text-slate-400 uppercase tracking-widest">Total Estimado</th>
                                    <th class="px-8 py-4 text-right text-xs font-black text-slate-400 uppercase tracking-widest">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($requests as $request)
                                <tr class="hover:bg-slate-50/50 transition-all group">
                                    <td class="px-8 py-5">
                                        <input type="checkbox" name="request_ids[]" value="{{ $request->id }}" class="request-checkbox w-5 h-5 rounded-lg border-slate-300 text-accent focus:ring-accent transition-all cursor-pointer area-{{ Str::slug($areaName) }}">
                                    </td>
                                    <td class="px-4 py-5 text-sm font-bold text-slate-900">{{ $request->code }}</td>
                                    <td class="px-4 py-5 text-sm font-medium text-slate-600">{{ $request->user->name }}</td>
                                    <td class="px-4 py-5 text-sm text-slate-500 font-medium">{{ $request->created_at->format('d/m/Y') }}</td>
                                    <td class="px-4 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider
                                            {{ $request->priority === 'urgente' ? 'bg-rose-100 text-rose-600' : 'bg-blue-100 text-blue-600' }}">
                                            {{ $request->priority }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-5 text-right text-sm font-black text-slate-900">
                                        {{ number_format($request->total_estimado, 2, ',', '.') }} Kz
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <a href="{{ route('purchase-requests.show', $request) }}" class="p-2 text-slate-400 hover:text-accent transition-colors">
                                            <i data-lucide="eye" class="w-5 h-5"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Barra de Ação Flutuante/Fixa no Fundo --}}
        <div class="sticky bottom-8 mt-10 bg-slate-900 rounded-3xl p-6 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="flex flex-col">
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Itens Selecionados</p>
                    <p class="text-2xl font-black text-white" id="selectedCount">0</p>
                </div>
                <div class="w-px h-10 bg-slate-700"></div>
                <div class="flex flex-col">
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Valor do Plano</p>
                    <p class="text-2xl font-black text-white" id="selectedTotal">0,00 Kz</p>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
                <input type="date" name="data_prevista" class="bg-slate-800 border-none rounded-2xl px-4 py-3 font-bold text-white focus:ring-2 focus:ring-accent transition-all text-sm" title="Data prevista para a compra">
                <button type="submit" class="w-full md:w-auto bg-accent text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all flex items-center justify-center gap-2">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                    Gerar Plano de Compras
                </button>
            </div>
        </div>
    </form>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.request-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const selectedTotal = document.getElementById('selectedTotal');

    function updateSummary() {
        let count = 0;
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                count++;
                // Buscar o valor na linha correspondente
                const row = cb.closest('tr');
                const valueText = row.querySelector('td:nth-last-child(2)').innerText;
                const value = parseFloat(valueText.replace(' Kz', '').replace(/\./g, '').replace(',', '.'));
                total += value;
            }
        });

        selectedCount.innerText = count;
        selectedTotal.innerText = total.toLocaleString('pt-PT', { minimumFractionDigits: 2 }) + ' Kz';
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateSummary);
    });

    window.toggleAreaRequests = function(slug, checked) {
        document.querySelectorAll('.area-' + slug).forEach(checkbox => {
            checkbox.checked = checked;
        });
        updateSummary();
    }
});
</script>
@endsection
