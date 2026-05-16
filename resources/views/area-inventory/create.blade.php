@extends('layouts.app')

@section('title', 'Adicionar Estoque à Área')
@section('header', 'Produção & Vendas')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('area-inventory.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
        <i data-lucide="arrow-left" class="w-6 h-6"></i>
    </a>
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Adicionar Estoque à Área</h1>
        <p class="text-slate-500 font-medium">Vincule um produto e defina a quantidade inicial para uma área específica.</p>
    </div>
</div>

<div class="max-w-3xl">
    <form action="{{ route('area-inventory.store') }}" method="POST" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        @csrf

        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Seleção da Área --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Área de Destino</label>
                    <select name="area_id" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                        <option value="">Selecione a área...</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                    @error('area_id') <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Seleção do Produto --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Produto</label>
                    <select name="product_id" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                        <option value="">Selecione o produto...</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-unit="{{ $product->unit }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Quantidade --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Quantidade Atual na Área</label>
                    <input type="number" name="quantity" step="0.001" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" value="{{ old('quantity', 0) }}">
                    @error('quantity') <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Unidade --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Unidade de Medida</label>
                    <input type="text" name="unit" id="unit-input" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" value="{{ old('unit') }}" placeholder="Ex: kg, un, L">
                    @error('unit') <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-4">
            <a href="{{ route('area-inventory.index') }}" class="px-8 py-3.5 rounded-2xl font-black text-slate-400 hover:text-slate-600 transition-all">Cancelar</a>
            <button type="submit" class="bg-accent text-white px-8 py-3.5 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all">
                Salvar Estoque
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelector('select[name="product_id"]').addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const unit = option.getAttribute('data-unit');
        if (unit) {
            document.getElementById('unit-input').value = unit;
        }
    });
</script>
@endsection
