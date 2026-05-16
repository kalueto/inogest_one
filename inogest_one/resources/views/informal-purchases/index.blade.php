@extends('layouts.app')
@section('title', 'Compras Informais')

@section('content')
<div class="space-y-10 animate-in fade-in duration-500">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Compras Informais</h1>
            <p class="text-slate-500 font-medium mt-1">Registo de compras efectuadas via caixa informal</p>
        </div>
        <div class="flex items-center gap-3">
            <x-button variant="outline" size="md" rounded="xl" href="{{ route('cash-boxes.index') }}">
                <x-slot:icon><i data-lucide="archive" class="w-4 h-4 text-slate-500"></i></x-slot:icon>
                Ver Caixa
            </x-button>
            <x-button variant="primary" size="md" rounded="xl" href="{{ route('informal-purchases.create') }}">
                <x-slot:icon><i data-lucide="shopping-cart" class="w-5 h-5"></i></x-slot:icon>
                Nova Compra
            </x-button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-kpi-card title="Total de Compras" value="{{ $purchases->total() }}" color="blue">
            <x-slot:icon><i data-lucide="shopping-bag" class="w-6 h-6"></i></x-slot:icon>
        </x-kpi-card>

        <x-kpi-card title="Este Mês" value="{{ \App\Models\Movement::where('reference', 'like', 'Compra Informal%')->whereMonth('created_at', now()->month)->count() }}" color="emerald">
            <x-slot:icon><i data-lucide="calendar" class="w-6 h-6"></i></x-slot:icon>
        </x-kpi-card>

        <x-kpi-card title="Página Actual" value="{{ $purchases->currentPage() }} / {{ $purchases->lastPage() }}" color="amber">
            <x-slot:icon><i data-lucide="layers" class="w-6 h-6"></i></x-slot:icon>
        </x-kpi-card>
    </div>

    {{-- Alertas --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 p-5 rounded-3xl flex items-center gap-4 shadow-sm">
        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-emerald-500 shadow-sm shrink-0">
            <i data-lucide="check-circle" class="w-6 h-6"></i>
        </div>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
    @endif

    {{-- Tabela de Compras --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h3 class="text-xl font-medium text-slate-900 tracking-tight">Histórico de Compras</h3>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $purchases->total() }} registos</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="py-4 px-8 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Referência</th>
                        <th class="py-4 px-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Produto / Descrição</th>
                        <th class="py-4 px-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Data</th>
                        <th class="py-4 px-4 text-right text-xs font-bold text-slate-400 uppercase tracking-widest">Qtd.</th>
                        <th class="py-4 px-4 text-right text-xs font-bold text-slate-400 uppercase tracking-widest">Custo Unit.</th>
                        <th class="py-4 px-8 text-right text-xs font-bold text-slate-400 uppercase tracking-widest">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $purchase)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="py-4 px-8">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-colors border border-slate-100">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                </div>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">
                                    {{ substr($purchase->id, 0, 8) }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                                {{ $purchase->reference }}
                            </p>
                            @if($purchase->description)
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5 line-clamp-1">{{ $purchase->description }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-xs font-bold text-slate-900 italic">{{ $purchase->created_at->format('d/m/Y') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">{{ $purchase->created_at->format('H:i') }}</p>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <span class="text-sm font-bold text-slate-700">
                                {{ number_format($purchase->quantity, 2, ',', '.') }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <span class="text-sm font-medium text-slate-600">
                                {{ number_format($purchase->unit_price ?? 0, 2, ',', '.') }} <span class="text-[10px] text-slate-400">KZ</span>
                            </span>
                        </td>
                        <td class="py-4 px-8 text-right">
                            <span class="text-sm font-bold text-slate-900">
                                {{ number_format(($purchase->unit_price ?? 0) * $purchase->quantity, 2, ',', '.') }}
                                <span class="text-[10px] text-slate-400 ml-1">KZ</span>
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-24 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <i data-lucide="shopping-bag" class="w-16 h-16 mb-4 opacity-10"></i>
                                <p class="text-lg font-medium tracking-tight">Nenhuma compra registada</p>
                                <p class="text-sm opacity-60 mb-6">As compras informais efectuadas aparecerão aqui.</p>
                                <x-button variant="primary" size="sm" rounded="xl" href="{{ route('informal-purchases.create') }}">
                                    <x-slot:icon><i data-lucide="plus" class="w-4 h-4"></i></x-slot:icon>
                                    Registar Compra
                                </x-button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($purchases->hasPages())
            <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/30">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
