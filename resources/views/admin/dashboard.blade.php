@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('header', 'Dashboard Super Admin')

@section('content')
<div class="max-w-7xl space-y-6 pb-20">
    <x-card padding="p-6">
        <h3 class="text-lg font-semibold text-[var(--text-primary)] mb-4">Filtros</h3>
        
        <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <x-select label="Empresa" name="company_id">
                <option value="">Todas as Empresas</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ $companyId == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </x-select>

            <x-input label="Data Início" name="start_date" type="date" value="{{ $startDate }}" />

            <x-input label="Data Fim" name="end_date" type="date" value="{{ $endDate }}" />

            <x-select label="Tipo de Entidade" name="entity_type">
                <option value="overview" {{ $entityType == 'overview' ? 'selected' : '' }}>Visão Geral</option>
                <option value="invoices" {{ $entityType == 'invoices' ? 'selected' : '' }}>Faturas</option>
                <option value="products" {{ $entityType == 'products' ? 'selected' : '' }}>Produtos</option>
                <option value="movements" {{ $entityType == 'movements' ? 'selected' : '' }}>Movimentos</option>
                <option value="purchase_requests" {{ $entityType == 'purchase_requests' ? 'selected' : '' }}>Pedidos de Compra</option>
                <option value="purchase_plans" {{ $entityType == 'purchase_plans' ? 'selected' : '' }}>Planos de Compra</option>
            </x-select>

            <div class="md:col-span-4 flex justify-end">
                <x-button type="submit" variant="primary" icon="fas fa-filter">
                    Filtrar
                </x-button>
            </div>
        </form>
    </x-card>

    @if(!$companyId)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-kpi-card 
            title="Total de Empresas" 
            value="{{ $stats['total_companies'] ?? 0 }}" 
            icon="fas fa-building" 
            color="primary" />
        
        <x-kpi-card 
            title="Total de Utilizadores" 
            value="{{ $stats['total_users'] ?? 0 }}" 
            icon="fas fa-users" 
            color="success" />
        
        <x-kpi-card 
            title="Planos de Compra" 
            value="{{ $stats['purchase_plans'] ?? 0 }}" 
            icon="fas fa-file-alt" 
            color="warning" />
        
        <x-kpi-card 
            title="Backups Criados" 
            value="{{ $stats['total_backups'] ?? 0 }}" 
            icon="fas fa-database" 
            color="primary" />
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach($stats as $key => $value)
        <x-kpi-card 
            title="{{ ucfirst(str_replace('_', ' ', $key)) }}" 
            value="{{ is_numeric($value) ? number_format($value, 0) : $value }}" 
            icon="fas fa-chart-bar" 
            color="primary" />
        @endforeach
    </div>
    @endif

    @if(!$companyId)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <a href="{{ route('admin.companies.index') }}" class="block">
            <x-card padding="p-6" class="bg-gradient-to-br from-[var(--nexa-primary)] to-[var(--nexa-primary-dark)] text-white hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Gestão de</p>
                        <p class="text-2xl font-bold">Empresas</p>
                    </div>
                    <i class="fas fa-building text-4xl opacity-80"></i>
                </div>
            </x-card>
        </a>

        <a href="{{ route('admin.plans.index') }}" class="block">
            <x-card padding="p-6" class="bg-gradient-to-br from-[var(--nexa-success)] to-[var(--nexa-success-dark)] text-white hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Gestão de</p>
                        <p class="text-2xl font-bold">Planos</p>
                    </div>
                    <i class="fas fa-file-alt text-4xl opacity-80"></i>
                </div>
            </x-card>
        </a>

        <a href="{{ route('admin.backups.index') }}" class="block">
            <x-card padding="p-6" class="bg-gradient-to-br from-[var(--nexa-warning)] to-[var(--nexa-warning-dark)] text-white hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Backup &</p>
                        <p class="text-2xl font-bold">Recuperação</p>
                    </div>
                    <i class="fas fa-database text-4xl opacity-80"></i>
                </div>
            </x-card>
        </a>

        <a href="{{ route('admin.audit.index') }}" class="block">
            <x-card padding="p-6" class="bg-gradient-to-br from-[var(--nexa-danger)] to-[var(--nexa-danger-dark)] text-white hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Auditoria &</p>
                        <p class="text-2xl font-bold">Logs</p>
                    </div>
                    <i class="fas fa-clipboard-list text-4xl opacity-80"></i>
                </div>
            </x-card>
        </a>
    </div>
    @endif

    <x-card padding="p-6">
        <h3 class="text-lg font-semibold text-[var(--text-primary)] mb-4">
            {{ $companyId ? ucfirst($entityType) : 'Empresas' }}
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[var(--bg-input)] border-b border-[var(--border-card)]">
                        @if($companyId)
                            @if($entityType == 'invoices')
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Nº Fatura</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Fornecedor</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Total</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Data</th>
                            @elseif($entityType == 'products')
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Produto</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Categoria</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Stock</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Mín. Stock</th>
                            @elseif($entityType == 'movements')
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Produto</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Tipo</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Quantidade</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Referência</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Data</th>
                            @endif
                        @else
                            <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Empresa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">NIF</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Faturas</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Produtos</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">Status</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-card)]">
                    @forelse($entities as $entity)
                    <tr class="hover:bg-[var(--bg-hover)] transition-colors">
                        @if($companyId)
                            @if($entityType == 'invoices')
                                <td class="px-4 py-3 text-sm font-medium text-[var(--text-primary)]">{{ $entity->invoice_number }}</td>
                                <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->supplier->company_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ number_format($entity->total_amount, 2) }} KZ</td>
                                <td class="px-4 py-3 text-center">
                                    <x-badge variant="{{ $entity->status == 'FINALIZED' ? 'success' : 'warning' }}">
                                        {{ $entity->status }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->created_at->format('Y-m-d') }}</td>
                            @elseif($entityType == 'products')
                                <td class="px-4 py-3 text-sm font-medium text-[var(--text-primary)]">{{ $entity->name }}</td>
                                <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->category ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ number_format($entity->lots_sum_current_quantity ?? 0, 0) }}</td>
                                <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ number_format($entity->min_stock, 0) }}</td>
                            @elseif($entityType == 'movements')
                                <td class="px-4 py-3 text-sm font-medium text-[var(--text-primary)]">{{ $entity->product->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <x-badge variant="{{ $entity->type == 'entrada' ? 'success' : 'danger' }}">
                                        {{ $entity->type }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ number_format($entity->quantity, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->reference }}</td>
                                <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->created_at->format('Y-m-d H:i') }}</td>
                            @endif
                        @else
                            <td class="px-4 py-3 text-sm font-medium text-[var(--text-primary)]">{{ $entity->name }}</td>
                            <td class="px-4 py-3 text-sm text-[var(--text-secondary)]">{{ $entity->nif }}</td>
                            <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ $entity->invoices_count ?? 0 }}</td>
                            <td class="px-4 py-3 text-sm text-right font-mono text-[var(--text-primary)]">{{ $entity->products_count ?? 0 }}</td>
                            <td class="px-4 py-3 text-center">
                                <x-badge variant="{{ $entity->status == 'active' ? 'success' : 'danger' }}">
                                    {{ $entity->status }}
                                </x-badge>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[var(--text-secondary)] text-sm">
                            <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                            <p>Nenhum registo encontrado</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(is_object($entities) && method_exists($entities, 'links'))
        <div class="mt-4">
            {{ $entities->links() }}
        </div>
        @endif
    </x-card>
</div>
@endsection
