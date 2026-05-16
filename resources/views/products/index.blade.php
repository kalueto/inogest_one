@extends('layouts.app')

@section('title', 'Controlo de Estoque')

@section('content')
<div class="space-y-10">

    {{-- Alertas de Sessão --}}
    @if(session('success'))
        <div class="nx-alert nx-alert-success mb-6">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="nx-alert nx-alert-danger mb-6">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
        <div>
            <h1 class="nx-h1">Controlo de Estoque</h1>
            <p class="nx-p">Gerencie o inventário e registre saídas de forma inteligente</p>
        </div>
        <div class="flex items-center gap-3">
            <button x-data x-on:click="$dispatch('open-modal', { name: 'add-product' })" 
                    class="nx-btn nx-btn-primary">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Novo Produto
            </button>
            
            <a href="{{ route('stock.export.pdf') }}" class="nx-btn nx-btn-secondary">
                <i data-lucide="file-text" class="w-4 h-4 text-rose-500"></i>
                PDF
            </a>
            <a href="{{ route('stock.export.excel') }}" class="nx-btn nx-btn-secondary">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-500"></i>
                Excel
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Total de Produtos --}}
        <div class="nx-card p-7">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <div class="min-w-0">
                    <p class="nx-p-subtle font-bold uppercase tracking-widest mb-1">Total de Produtos</p>
                    <p class="text-3xl font-bold tracking-tight">{{ $summary['total_products'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        {{-- Itens em Stock --}}
        <div class="nx-card p-7">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div class="min-w-0">
                    <p class="nx-p-subtle font-bold uppercase tracking-widest mb-1">Itens em Stock</p>
                    <p class="text-3xl font-bold tracking-tight">{{ number_format($summary['total_items'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- Valor Total --}}
        <div class="nx-card p-7">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-accent/5 text-accent rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <div class="min-w-0">
                    <p class="nx-p-subtle font-bold uppercase tracking-widest mb-1">Valor do Inventário</p>
                    <p class="text-3xl font-bold tracking-tight">
                        {{ number_format($summary['total_value'] ?? 0, 2, ',', '.') }}
                        <span class="text-sm text-slate-400 font-medium">KZ</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabela Principal --}}
    <div class="nx-card overflow-hidden">
        {{-- Barra Superior: Título + Filtros --}}
        <div class="nx-card-header !py-6 flex flex-col md:flex-row justify-between items-center gap-5">
            <h2 class="nx-h2 !text-base">
                Inventário Actual
                <span class="ml-2 text-sm font-normal text-slate-400">({{ $products->total() }} registos)</span>
            </h2>

            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="relative group flex-1 min-w-[260px]">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Pesquisar por nome ou código..." class="nx-input !pl-11">
                </div>

                <select name="status" x-on:change="$el.form.submit()" class="nx-input !w-auto">
                    <option value="" {{ !request('status') ? 'selected' : '' }}>Todos os Status</option>
                    <option value="in_stock" {{ request('status') === 'in_stock' ? 'selected' : '' }}>Em Stock</option>
                    <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Stock Baixo</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Sem Stock</option>
                </select>

                <button type="submit" class="nx-btn nx-btn-primary">Filtrar</button>

                @if(request('search') || request('status'))
                    <a href="{{ route('products.index') }}" class="nx-btn nx-btn-secondary">Limpar</a>
                @endif
            </form>
        </div>

        {{-- Tabela --}}
        <div class="nx-table-wrapper border-0">
            <table class="nx-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th class="text-right">Quantidade</th>
                        <th class="text-right">Custo Médio</th>
                        <th class="text-right">Total Valor</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Acções</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($products as $product)
                        @php
                            $qty       = (float) ($product->current_stock ?? 0);
                            $minStock  = (float) ($product->min_stock ?? 10);
                            $activeLots = $product->lots->where('current_quantity', '>', 0);
                            $avgCost   = $activeLots->count() > 0
                                ? $activeLots->avg('unit_cost')
                                : ($product->unit_price ?? 0);
                            $totalVal  = $activeLots->sum(fn($l) => $l->current_quantity * $l->unit_cost);
                        @endphp
                        <tr class="group" x-data="{ open: false }">
                            <td>
                                <div>
                                    <p class="font-bold group-hover:text-accent transition-colors">{{ $product->name }}</p>
                                    <p class="nx-p-subtle font-bold uppercase tracking-widest mt-0.5">
                                        {{ $product->category ?? 'Geral' }}
                                        @if($product->barcode) · <span class="font-mono">{{ $product->barcode }}</span> @endif
                                    </p>
                                </div>
                            </td>
                            <td class="text-right">
                                <span class="font-bold {{ $qty <= $minStock ? 'text-rose-500' : '' }}">
                                    {{ number_format($qty, 0, ',', '.') }}
                                </span>
                                <span class="nx-p-subtle ml-1 uppercase">{{ $product->unit }}</span>
                            </td>
                            <td class="text-right">
                                <span class="nx-p italic">{{ number_format($avgCost, 2, ',', '.') }} KZ</span>
                            </td>
                            <td class="text-right">
                                <span class="font-bold text-accent">{{ number_format($totalVal, 2, ',', '.') }} KZ</span>
                            </td>
                            <td class="text-center">
                                <span class="nx-badge 
                                    {{ $qty <= 0 ? 'nx-badge-danger' : ($qty <= $minStock ? 'nx-badge-warning' : 'nx-badge-success') }}">
                                    <span class="nx-badge-dot {{ $qty <= 0 ? 'bg-rose-500' : ($qty <= $minStock ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                                    {{ $qty <= 0 ? 'Sem Stock' : ($qty <= $minStock ? 'Stock Baixo' : 'Em Stock') }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('movements.index', ['product_id' => $product->id]) }}"
                                       title="Ver Movimentações" class="nx-btn-icon hover:text-accent">
                                        <i data-lucide="activity" class="w-4 h-4"></i>
                                    </a>

                                    {{-- Botão Editar --}}
                                    <button type="button"
                                            x-on:click="$dispatch('open-modal', { name: 'edit-product-{{ $product->id }}' })"
                                            title="Editar Produto"
                                            class="p-2.5 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    {{-- Botão Registar Saída (Toggle) --}}
                                    <button type="button"
                                            x-on:click="open = !open"
                                            title="Registar Saída"
                                            class="p-2.5 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all"
                                            :class="{ 'text-rose-600 bg-rose-50': open }">
                                        <i data-lucide="minus-circle" class="w-4 h-4"></i>
                                    </button>

                                    {{-- Botão Apagar --}}
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja apagar este produto? Esta ação não pode ser desfeita.')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Apagar Produto"
                                                class="p-2.5 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>

                                {{-- Formulário de Saída (Expandível) --}}
                                <div x-show="open" x-cloak class="mt-3 p-3 bg-rose-50/50 rounded-xl border border-rose-100">
                                    <form action="{{ route('products.withdraw', $product) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <input type="number" name="quantity" min="0.01" step="0.01" placeholder="Qtd." required
                                               class="nx-input !py-1.5 !px-3 !w-24">
                                        <input type="hidden" name="reference" value="Saída Manual — Inventário">
                                        <button type="submit" class="nx-btn nx-btn-primary !px-3 !py-1.5 !text-xs bg-rose-500 hover:bg-rose-600">
                                            Retirar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-24 text-center">
                                <i data-lucide="package-open" class="w-16 h-16 mx-auto text-slate-300 mb-4"></i>
                                <p class="nx-h2">Nenhum produto em stock</p>
                                <p class="nx-p">Tente ajustar os filtros ou cadastrar um novo item.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($products->hasPages())
            <div class="nx-card-footer !bg-transparent">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Novo Produto --}}
    <x-modal name="add-product" title="Cadastrar Novo Produto">
        <form action="{{ route('products.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input name="name" label="Nome do Produto" placeholder="Ex: Cimento Portland" required />
                <x-input name="category" label="Categoria" placeholder="Ex: Construção" />
                <x-input name="unit" label="Unidade (Ex: kg, un, l)" placeholder="un" required />
                <x-input name="min_stock" type="number" step="0.01" label="Stock Mínimo (Alerta)" value="10" required />
                <x-input name="barcode" label="Código de Barras (Opcional)" />
                <x-input name="unit_price" type="number" step="0.01" label="Preço Unitário Base (KZ)" />
            </div>
            
            <div class="flex justify-end gap-3 mt-8">
                <x-button type="button" variant="ghost" x-on:click="$dispatch('close')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar Produto</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modais de Edição --}}
    @foreach($products as $product)
        <x-modal name="edit-product-{{ $product->id }}" title="Editar Produto: {{ $product->name }}">
            <form action="{{ route('products.update', $product) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input name="name" label="Nome do Produto" value="{{ $product->name }}" required />
                    <x-input name="category" label="Categoria" value="{{ $product->category }}" />
                    <x-input name="unit" label="Unidade" value="{{ $product->unit }}" required />
                    <x-input name="min_stock" type="number" step="0.01" label="Stock Mínimo" value="{{ $product->min_stock }}" required />
                    <x-input name="barcode" label="Código de Barras" value="{{ $product->barcode }}" />
                    <x-input name="unit_price" type="number" step="0.01" label="Preço Unitário Base (KZ)" value="{{ $product->unit_price }}" />
                </div>
                
                <div class="flex justify-end gap-3 mt-8">
                    <x-button type="button" variant="ghost" x-on:click="$dispatch('close')">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Atualizar Produto</x-button>
                </div>
            </form>
        </x-modal>
    @endforeach

</div>
@endsection
