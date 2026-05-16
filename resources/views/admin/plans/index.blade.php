@extends('layouts.app')

@section('title', 'Gestão de Subscrições')
@section('header', 'Painel Financeiro SaaS')

@section('content')
<div class="max-w-7xl">
    {{-- Estatísticas SaaS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Receita Ativa</p>
            <p class="text-3xl font-black text-slate-900">{{ number_format($stats['total_revenue'], 2) }} <span class="text-sm font-bold text-slate-400">AOA</span></p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Clientes Ativos</p>
            <p class="text-3xl font-black text-slate-900">{{ $stats['active_subscriptions'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Pagamentos Pendentes</p>
            <p class="text-3xl font-black text-rose-500">{{ $stats['pending_payments'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Planos Expirados</p>
            <p class="text-3xl font-black text-slate-400">{{ $stats['expired_plans'] }}</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm mb-8">
        <form method="GET" action="{{ route('admin.plans.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Empresa</label>
                <select name="company_id" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                    <option value="">Todas as empresas</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Status do Pagamento</label>
                <select name="status" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                    <option value="">Todos os status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativo / Pago</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expirado</option>
                    <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
            <button type="submit" class="bg-slate-900 text-white px-8 py-3.5 rounded-2xl font-black hover:bg-slate-800 transition-all">
                Filtrar Resultados
            </button>
        </form>
    </div>

    {{-- Tabela de Faturação --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Nº Fatura</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Empresa</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Plano SaaS</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Valor Pago</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-widest">Data</th>
                        <th class="px-8 py-5 text-center text-xs font-black text-slate-400 uppercase tracking-widest">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($subscriptions as $sub)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-5 text-sm font-mono font-bold text-slate-900">{{ $sub->invoice_number }}</td>
                        <td class="px-8 py-5">
                            <p class="text-sm font-black text-slate-900">{{ $sub->company->name }}</p>
                            <p class="text-xs text-slate-400 font-medium italic">{{ $sub->company->email }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black
                                {{ $sub->plan_name === 'enterprise' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $sub->plan_name === 'premium' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $sub->plan_name === 'basic' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $sub->plan_name === 'free' ? 'bg-slate-100 text-slate-500' : '' }}">
                                {{ strtoupper($sub->plan_name) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-sm font-black text-slate-900">
                            {{ number_format($sub->amount, 2) }} {{ $sub->currency }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black
                                {{ $sub->status === 'active' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                {{ $sub->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $sub->status === 'expired' ? 'bg-rose-100 text-rose-700' : '' }}
                                {{ $sub->status === 'canceled' ? 'bg-slate-100 text-slate-500' : '' }}">
                                {{ strtoupper($sub->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-sm text-slate-500 font-medium">
                            {{ $sub->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.companies.show', $sub->company_id) }}" class="p-2 text-slate-400 hover:text-accent transition-colors" title="Ver Empresa">
                                    <i data-lucide="external-link" class="w-5 h-5"></i>
                                </a>
                                @if($sub->status === 'pending')
                                <form action="{{ route('admin.plans.force-approve', $sub->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-emerald-500 hover:scale-110 transition-all" title="Aprovar Pagamento">
                                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i data-lucide="receipt" class="w-12 h-12 text-slate-200 mb-4"></i>
                                <p class="text-slate-500 font-bold">Nenhum registo de faturação encontrado.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscriptions->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
            {{ $subscriptions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
