@extends('layouts.app')
@section('title', 'Nova Compra Informal (Caixa)')

@section('content')
@section('content')
<div class="max-w-4xl mx-auto space-y-10 animate-in fade-in duration-500">
    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Novo Produto (Caixa)</h1>
            <p class="text-slate-500 font-medium mt-1">Registe compras rápidas pagas com dinheiro vivo</p>
        </div>
        <x-button variant="outline" size="md" rounded="xl" href="{{ route('cash-boxes.index') }}">
            <x-slot:icon><i data-lucide="arrow-left" class="w-4 h-4"></i></x-slot:icon>
            Voltar ao Caixa
        </x-button>
    </div>

    @if($errors->has('error'))
        <div class="flex items-center gap-4 p-5 bg-rose-50 border border-rose-100 text-rose-800 rounded-3xl shadow-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-500 shrink-0"></i>
            <span class="text-sm font-medium">{{ $errors->first('error') }}</span>
        </div>
    @endif

    <form action="{{ route('informal-purchases.store') }}" method="POST" class="space-y-8" x-data="{ 
        quantity: 1, 
        unit_price: 0,
        get total() { return (this.quantity * this.unit_price).toFixed(2) }
    }">
        @csrf

        {{-- Secção: Detalhes do Produto --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-xl font-medium text-slate-900 tracking-tight">Detalhes do Produto</h2>
            </div>
            
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nome do Produto --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nome do Produto *</label>
                    <input type="text" name="name" list="existing-products" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all"
                           placeholder="Ex: Arroz Tio Lucas 1kg">
                    <datalist id="existing-products">
                        @foreach($products as $p)
                            <option value="{{ $p->name }}">
                        @endforeach
                    </datalist>
                </div>

                {{-- Categoria --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Categoria *</label>
                    <select name="category" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-700 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all cursor-pointer">
                        <option value="">Seleccione...</option>
                        @foreach($categories as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Fornecedor --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Fornecedor (Opcional)</label>
                    <input type="text" name="supplier"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all"
                           placeholder="Ex: Mercado Municipal">
                </div>

                {{-- Quantidade --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Quantidade *</label>
                    <input type="number" name="quantity" step="0.01" min="0.01" required x-model="quantity"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all">
                </div>

                {{-- Unidade --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Unidade *</label>
                    <select name="unit" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-700 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all cursor-pointer">
                        <option value="un">Unidade (un)</option>
                        <option value="kg">Quilograma (kg)</option>
                        <option value="lt">Litro (lt)</option>
                        <option value="cx">Caixa (cx)</option>
                        <option value="pc">Pacote (pc)</option>
                    </select>
                </div>

                {{-- Preço Unitário --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Preço Unitário (KZ) *</label>
                    <input type="number" name="unit_price" step="0.01" min="0" required x-model="unit_price"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all"
                           placeholder="0,00">
                </div>

                {{-- Preço Total --}}
                <div class="flex flex-col justify-end">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Total a Pagar</label>
                    <div class="w-full bg-slate-900 border border-slate-900 rounded-2xl px-6 py-3.5 text-xl font-bold text-white flex justify-between items-center shadow-lg shadow-slate-100">
                        <span x-text="total"></span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">KZ</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Secção: Informações Técnicas --}}
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-xl font-medium text-slate-900 tracking-tight">Informações de Lote & Stock</h2>
            </div>
            
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Data de Expiração --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Data de Expiração</label>
                    <input type="date" name="expiration_date"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all">
                </div>

                {{-- Stock Mínimo --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Stock Mínimo (Alerta)</label>
                    <input type="number" name="min_stock" step="0.01" min="0"
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all"
                           placeholder="Ex: 5">
                </div>

                {{-- Notas --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Notas Adicionais</label>
                    <textarea name="description" rows="3"
                              class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm font-medium text-slate-900 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all"
                              placeholder="Ex: Compra urgente para reposição de estoque diário..."></textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 pt-4">
            <x-button variant="outline" size="md" rounded="xl" href="{{ route('cash-boxes.index') }}">Descartar</x-button>
            <x-button type="submit" variant="primary" size="lg" rounded="xl" class="px-10">
                <x-slot:icon><i data-lucide="check-circle" class="w-5 h-5"></i></x-slot:icon>
                Confirmar & Baixar no Caixa
            </x-button>
        </div>
    </form>
</div>
@endsection
@endsection
