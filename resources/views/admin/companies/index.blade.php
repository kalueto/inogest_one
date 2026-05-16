@extends('layouts.app')

@section('title', 'Gestão de Empresas')

@section('header', 'Gestão de Empresas')

@section('content')
<div class="max-w-7xl">

    @if(session('success'))
        <div class="nx-alert nx-alert-success mb-6">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Estatísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="nx-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest">Total Empresas</p>
                    <p class="text-3xl font-bold tracking-tight mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-accent/10 text-accent rounded-2xl flex items-center justify-center">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="nx-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest">Empresas Ativas</p>
                    <p class="text-3xl font-bold text-emerald-500 tracking-tight mt-1">{{ $stats['active'] }}</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="nx-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest">Empresas Inativas</p>
                    <p class="text-3xl font-bold text-rose-500 tracking-tight mt-1">{{ $stats['inactive'] }}</p>
                </div>
                <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="x-circle" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros e Ações --}}
    <div class="nx-card p-6 mb-8">
        <div class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="nx-label">Pesquisar Empresa</label>
                <input type="text" id="searchInput" placeholder="Nome, NIF ou email..." value="{{ $search }}"
                       class="nx-input">
            </div>

            <div class="w-full md:w-48">
                <label class="nx-label">Estado</label>
                <select id="statusFilter" class="nx-input">
                    <option value="">Todos</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Ativas</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inativas</option>
                </select>
            </div>

            <div class="w-full md:w-48">
                <label class="nx-label">Plano de Subscrição</label>
                <select id="planFilter" class="nx-input">
                    <option value="">Todos os Planos</option>
                    <option value="free" {{ $plan === 'free' ? 'selected' : '' }}>Free</option>
                    <option value="basic" {{ $plan === 'basic' ? 'selected' : '' }}>Basic</option>
                    <option value="premium" {{ $plan === 'premium' ? 'selected' : '' }}>Premium</option>
                    <option value="enterprise" {{ $plan === 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                </select>
            </div>

            <a href="{{ route('admin.companies.create') }}" class="nx-btn nx-btn-primary">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Nova Empresa
            </a>
        </div>
    </div>

    {{-- Tabela de Empresas --}}
    <div class="nx-table-wrapper">
        <table class="nx-table">
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>NIF</th>
                    <th>Plano</th>
                    <th class="text-center">Utiliz.</th>
                    <th class="text-center">Faturas</th>
                    <th class="text-center">Prod.</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>
                            <div>
                                <p class="font-bold">{{ $company->name }}</p>
                                <p class="nx-p-subtle">{{ $company->email }}</p>
                            </div>
                        </td>
                        <td><span class="nx-p">{{ $company->nif }}</span></td>
                        <td>
                            <span class="nx-badge
                                {{ $company->plan_name === 'enterprise' ? 'nx-badge-danger' : '' }}
                                {{ $company->plan_name === 'premium' ? 'nx-badge-info' : '' }}
                                {{ $company->plan_name === 'basic' ? 'nx-badge-success' : '' }}
                                {{ $company->plan_name === 'free' ? 'nx-badge-muted' : '' }}">
                                {{ ucfirst($company->plan_name) }}
                            </span>
                        </td>
                        <td class="text-center font-semibold text-slate-600">{{ $company->users_count }}</td>
                        <td class="text-center font-semibold text-slate-600">{{ $company->invoices_count }}</td>
                        <td class="text-center font-semibold text-slate-600">{{ $company->products_count }}</td>
                        <td class="text-center">
                            @if($company->is_active)
                                <span class="nx-badge nx-badge-success">
                                    <span class="nx-badge-dot bg-emerald-500"></span>
                                    Ativa
                                </span>
                            @else
                                <span class="nx-badge nx-badge-danger">
                                    <span class="nx-badge-dot bg-rose-500"></span>
                                    Inativa
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.companies.show', $company) }}" class="nx-btn-icon hover:text-accent" title="Ver detalhes">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('admin.companies.edit', $company) }}" class="nx-btn-icon hover:text-accent" title="Editar">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-20 text-center">
                            <i data-lucide="building" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                            <p class="nx-p">Nenhuma empresa encontrada</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($companies->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $companies->links() }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const planFilter = document.getElementById('planFilter');

    function applyFilters() {
        const params = new URLSearchParams(window.location.search);
        
        if (searchInput.value) {
            params.set('search', searchInput.value);
        } else {
            params.delete('search');
        }
        
        if (statusFilter.value) {
            params.set('status', statusFilter.value);
        } else {
            params.delete('status');
        }
        
        if (planFilter.value) {
            params.set('plan', planFilter.value);
        } else {
            params.delete('plan');
        }
        
        window.location.search = params.toString();
    }

    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    statusFilter.addEventListener('change', applyFilters);
    planFilter.addEventListener('change', applyFilters);
});
</script>
@endpush
@endsection
