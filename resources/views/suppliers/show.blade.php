@extends('layouts.app')

@section('title', 'Fornecedor: ' . $supplier->company_name)

@section('header', 'Detalhes do Fornecedor')

@section('content')
<div class="space-y-8">
    {{-- Header com Ações --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <a href="{{ route('suppliers.index') }}" class="text-xs font-bold text-slate-500 hover:text-accent flex items-center transition-colors mb-3 uppercase tracking-widest group">
                <i data-lucide="arrow-left" class="w-3 h-3 mr-2 transition-transform group-hover:-translate-x-1"></i>
                Lista de Fornecedores
            </a>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $supplier->company_name }}</h1>
            <p class="text-slate-400 text-sm font-medium mt-1">NIF: {{ $supplier->nif ?? 'Não registado' }}</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="bg-white border border-slate-200 text-slate-700 font-black py-3 px-6 rounded-2xl shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2 active:scale-95">
                <i data-lucide="edit-3" class="w-5 h-5"></i>
                Editar Cadastro
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Informações de Contacto --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Informações Institucionais</h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email Principal</p>
                        <p class="text-sm font-bold text-slate-900">{{ $supplier->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Telefone / Contacto</p>
                        <p class="text-sm font-bold text-slate-900">{{ $supplier->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Endereço Fiscal</p>
                        <p class="text-sm font-bold text-slate-900">{{ $supplier->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Dados Bancários --}}
            <div class="bg-slate-900 rounded-3xl shadow-xl overflow-hidden text-white">
                <div class="p-8 border-b border-white/5 bg-white/5">
                    <h3 class="text-sm font-black text-white uppercase tracking-tight">Dados para Pagamento</h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Banco</p>
                        <p class="text-sm font-bold text-white">{{ $supplier->bank_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Agência</p>
                        <p class="text-sm font-bold text-white">{{ $supplier->agency ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Número de Conta</p>
                        <p class="text-sm font-bold text-white">{{ $supplier->account }}{{ $supplier->account_digit ? '-' . $supplier->account_digit : '' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Histórico e Status --}}
        <div class="space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight mb-6">Estado do Fornecedor</h3>
                <div class="flex items-center justify-between p-4 rounded-2xl {{ $supplier->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    <span class="text-xs font-black uppercase tracking-widest">{{ $supplier->is_active ? 'Activo' : 'Inactivo' }}</span>
                    <i data-lucide="{{ $supplier->is_active ? 'check-circle' : 'x-circle' }}" class="w-6 h-6"></i>
                </div>
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Notas Internas</p>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $supplier->notes ?? 'Sem observações registadas.' }}</p>
                </div>
            </div>

            {{-- Timeline de Histórico --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight mb-6">Histórico Recente</h3>
                <div class="space-y-6">
                    @forelse($supplier->histories as $history)
                    <div class="relative pl-6 border-l-2 border-slate-100 pb-2 last:pb-0">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-white border-2 border-accent"></div>
                        <p class="text-xs font-black text-slate-900">{{ $history->action }}</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $history->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-[10px] text-slate-500 mt-2 italic">"{{ $history->details }}"</p>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 italic">Sem registos de histórico.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
