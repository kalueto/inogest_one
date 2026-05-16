@extends('layouts.app')

@section('title', 'Detalhes da Empresa')

@section('header', $company->name)

@section('content')
<div class="max-w-7xl">

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Ações --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.companies.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar
        </a>
        <a href="{{ route('admin.companies.edit', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-white font-medium hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Editar
        </a>
        @if(!$company->is_active)
        <form action="{{ route('admin.companies.activate', $company) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg text-white font-medium hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Reativar
            </button>
        </form>
        @endif
    </div>

    {{-- Estatísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs font-medium text-slate-600 mb-1">Usuários</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['users'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs font-medium text-slate-600 mb-1">Faturas</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['invoices'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs font-medium text-slate-600 mb-1">Produtos</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['products'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs font-medium text-slate-600 mb-1">Movimentos</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['movements'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs font-medium text-slate-600 mb-1">Fornecedores</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['suppliers'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Informações da Empresa --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Informações da Empresa</h3>
            
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Nome</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $company->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Slug</dt>
                    <dd class="mt-1 text-sm font-mono text-slate-900">{{ $company->slug }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">NIF</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $company->nif }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Email</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $company->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Telefone</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $company->phone ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Status</dt>
                    <dd class="mt-1">
                        @if($company->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Ativa</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inativa</span>
                        @endif
                    </dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-medium text-slate-500 uppercase">Endereço</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $company->address ?? 'N/A' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Plano --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Plano</h3>
            
            <div class="text-center mb-4">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-bold
                    {{ $company->plan_name === 'enterprise' ? 'bg-purple-100 text-purple-800' : '' }}
                    {{ $company->plan_name === 'premium' ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $company->plan_name === 'basic' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $company->plan_name === 'free' ? 'bg-slate-100 text-slate-800' : '' }}">
                    {{ ucfirst($company->plan_name) }}
                </span>
            </div>
            
            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Limite de Itens</dt>
                    <dd class="mt-1 text-2xl font-bold text-slate-900">{{ $company->plan_item_limit }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-500 uppercase">Criada em</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $company->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Usuários --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Usuários ({{ $company->users->count() }})</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Nome</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Role</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Criado em</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($company->users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $user->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500 text-sm">Nenhum usuário cadastrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Histórico de Faturamento (Subscrições) --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Histórico de Faturamento & Planos</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Nº Fatura</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Plano</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Valor</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Período</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($company->subscriptions as $sub)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-mono text-slate-900">{{ $sub->invoice_number }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-slate-700">{{ ucfirst($sub->plan_name) }}</td>
                        <td class="px-4 py-3 text-sm font-black text-slate-900">{{ number_format($sub->amount, 2) }} {{ $sub->currency }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $sub->starts_at->format('d/m/Y') }} - {{ $sub->ends_at?->format('d/m/Y') ?? 'Vitalício' }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold 
                                {{ $sub->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($sub->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $sub->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500 text-sm italic">Nenhum registo de faturação encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
