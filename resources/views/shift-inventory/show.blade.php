@extends('layouts.app')

@section('title', 'Detalhes do Turno')
@section('header', 'Controlo de Produção')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('shift-inventory.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Turno #{{ substr($shiftInventory->id, 0, 8) }}</h1>
            <p class="text-slate-500 font-medium">{{ $shiftInventory->shift_date->format('d/m/Y') }} — {{ $shiftInventory->shift_name }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        @if($shiftInventory->status === 'aberto')
            <form action="{{ route('shift-inventory.close', $shiftInventory) }}" method="POST" onsubmit="return confirm('Deseja realmente fechar este turno? Isto irá processar o consumo automático de stock de todos os ingredientes baseados nas vendas do dia.')">
                @csrf
                <button type="submit" class="flex items-center gap-2 bg-amber-500 text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-amber-500/20 hover:scale-105 transition-all">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                    Finalizar & Abater Stock
                </button>
            </form>
        @elseif($shiftInventory->status === 'fechado')
            <button x-data @click="$dispatch('open-validation-modal')" class="flex items-center gap-2 bg-accent text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-accent/20 hover:scale-105 transition-all">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                Validar Inventário (Gerente)
            </button>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Info Geral --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Informações Gerais</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-bold text-slate-400">Estado</span>
                    @if($shiftInventory->status === 'aberto')
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-100">Aberto</span>
                    @elseif($shiftInventory->status === 'fechado')
                        <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100">Fechado</span>
                    @else
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">Validado</span>
                    @endif
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-bold text-slate-400">Área</span>
                    <span class="text-sm font-black text-slate-700">{{ $shiftInventory->area->name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-bold text-slate-400">Responsável</span>
                    <span class="text-sm font-black text-slate-700">{{ $shiftInventory->responsible }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-bold text-slate-400">Total Vendas</span>
                    <span class="text-lg font-black text-slate-900">{{ number_format($shiftInventory->total_sales_amount, 2, ',', '.') }}€</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Notas / Logs</h3>
            <div class="bg-slate-50 p-4 rounded-2xl text-sm font-medium text-slate-600 whitespace-pre-line leading-relaxed">
                {{ $shiftInventory->notes ?? 'Nenhuma observação registada.' }}
            </div>
        </div>
    </div>

    {{-- Resumo de Inteligência --}}
    <div class="lg:col-span-2 space-y-6">
        @if($shiftInventory->status === 'aberto')
            {{-- Contador de Vendas Importadas --}}
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Vendas prontas para processar</h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Total importado</span>
                            <span class="text-4xl font-black text-slate-900">{{ $salesCount }}</span>
                            <span class="text-sm font-bold text-slate-400"> linhas</span>
                        </div>
                        <div class="rounded-2xl p-6 border {{ $salesWithBom === $salesCount && $salesCount > 0 ? 'bg-emerald-50 border-emerald-100' : 'bg-amber-50 border-amber-100' }}">
                            <span class="text-[10px] font-black {{ $salesWithBom === $salesCount && $salesCount > 0 ? 'text-emerald-400' : 'text-amber-400' }} uppercase tracking-widest block mb-2">Com Ficha Técnica</span>
                            <span class="text-4xl font-black {{ $salesWithBom === $salesCount && $salesCount > 0 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $salesWithBom }}</span>
                            <span class="text-sm font-bold {{ $salesWithBom === $salesCount && $salesCount > 0 ? 'text-emerald-400' : 'text-amber-400' }}"> / {{ $salesCount }}</span>
                        </div>
                    </div>

                    @if($salesCount === 0)
                        <div class="flex items-start gap-3 bg-amber-50 rounded-2xl p-4 border border-amber-100">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-black text-amber-700 text-sm">Nenhuma venda importada para hoje</p>
                                <p class="font-medium text-amber-600 text-xs mt-1">
                                    <a href="{{ route('sales-mirror.create') }}" class="underline">Importe o relatório do seu software de faturação</a> antes de fechar o turno.
                                </p>
                            </div>
                        </div>
                    @elseif($salesWithBom < $salesCount)
                        <div class="flex items-start gap-3 bg-amber-50 rounded-2xl p-4 border border-amber-100">
                            <i data-lucide="info" class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5"></i>
                            <p class="font-medium text-amber-600 text-sm">
                                {{ $salesCount - $salesWithBom }} produto(s) sem Ficha Técnica — o seu stock não será abatido.
                                <a href="{{ route('bom.index') }}" class="underline font-black">Criar fichas técnicas em falta →</a>
                            </p>
                        </div>
                    @else
                        <div class="flex items-start gap-3 bg-emerald-50 rounded-2xl p-4 border border-emerald-100">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5"></i>
                            <p class="font-black text-emerald-700 text-sm">Todos os produtos têm Ficha Técnica vinculada. O consumo será completo.</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Resumo de Consumo Automático</h3>
                </div>
                <div class="p-8">
                    <p class="text-slate-500 font-medium mb-6">Aqui serão listados os desvios calculados após a conferência física (Funcionalidade em desenvolvimento).</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-2">Margem Bruta (Estimada)</span>
                            <span class="text-3xl font-black text-slate-900">--%</span>
                        </div>
                        <div class="p-6 bg-emerald-50 rounded-3xl border border-emerald-100">
                            <span class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em] block mb-2">Eficiência de Stock</span>
                            <span class="text-3xl font-black text-emerald-600">Alta</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modal de Validação --}}
<div x-data="{ open: false }" 
     x-show="open" 
     @open-validation-modal.window="open = true"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
     x-cloak>
    <div @click.away="open = false" class="bg-white rounded-[2.5rem] w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="p-8 border-b border-slate-100">
            <h3 class="text-2xl font-black text-slate-900 tracking-tight">Validar Turno</h3>
            <p class="text-slate-500 font-medium">Confirme que os consumos e valores estão corretos.</p>
        </div>
        <form action="{{ route('shift-inventory.validate', $shiftInventory) }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Notas de Auditoria</label>
                <textarea name="validation_notes" rows="4" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" placeholder="Observações do gerente..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" @click="open = false" class="flex-1 bg-slate-100 text-slate-600 px-6 py-4 rounded-2xl font-black hover:bg-slate-200 transition-all">Cancelar</button>
                <button type="submit" class="flex-2 bg-accent text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all">Confirmar Validação</button>
            </div>
        </form>
    </div>
</div>

@endsection
