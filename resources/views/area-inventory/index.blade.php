@extends('layouts.app')

@section('title', 'Estoque por Área')
@section('header', 'Produção & Vendas')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Estoque por Área</h1>
        <p class="text-slate-500 font-medium">Visualize e gerencie as quantidades de produtos alocadas em cada área de produção.</p>
    </div>
    <a href="{{ route('area-inventory.create') }}" class="flex items-center gap-2 bg-accent text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-accent/20 hover:scale-105 transition-all">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Adicionar ao Estoque
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-100 rounded-3xl p-6 flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i>
        <p class="font-bold text-emerald-700 text-sm">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Inventário Ativo</h3>
        <span class="text-xs font-bold text-slate-400">{{ $inventories->total() }} itens listados</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Área</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Produto</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Quantidade</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Unidade</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($inventories as $inv)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-6 py-4 font-bold text-slate-900">
                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-xs">
                            {{ $inv->area->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-black text-slate-900">{{ $inv->product->name ?? 'Produto removido' }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ $inv->product->category ?? 'Geral' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right font-black text-slate-900">
                        {{ number_format($inv->quantity, 3, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 font-bold text-slate-400 uppercase text-xs">
                        {{ $inv->unit }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('area-inventory.destroy', $inv) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Remover este item do inventário desta área?')" class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-rose-50 hover:text-rose-500 transition-all opacity-0 group-hover:opacity-100">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                <i data-lucide="package-search" class="w-10 h-10 text-slate-200"></i>
                            </div>
                            <p class="text-slate-500 font-bold text-lg mb-1">Nenhum estoque encontrado</p>
                            <p class="text-slate-400 text-sm">Transfira stock do Economato ou adicione manualmente.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($inventories->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $inventories->links() }}
    </div>
    @endif
</div>
@endsection
