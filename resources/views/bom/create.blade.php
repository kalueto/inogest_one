@extends('layouts.app')

@section('title', 'Nova Ficha Técnica')
@section('header', 'Produção & Vendas')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('bom.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
        <i data-lucide="arrow-left" class="w-6 h-6"></i>
    </a>
    <div>
        <h1 class="text-3xl font-semibold text-slate-900 tracking-tight">Nova Ficha Técnica</h1>
        <p class="text-slate-500 font-medium">Cadastre os ingredientes e custos de produção para abatimento automático.</p>
    </div>
</div>

<form action="{{ route('bom.store') }}" method="POST" x-data="bomForm()" class="space-y-8">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Lado Esquerdo: Info Geral --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-6">Informações Gerais</h3>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Nome da Receita</label>
                        <input type="text" name="name" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" value="{{ old('name') }}" placeholder="Ex: Arroz de Marisco">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Categoria</label>
                        <select name="category" required class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                            <option value="">Selecione...</option>
                            @foreach(\App\Models\BillOfMaterials::CATEGORIES as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Área de Produção</label>
                        <select name="area_id" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                            <option value="">Sem área específica</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Porções</label>
                            <input type="number" name="portion_quantity" required min="1" step="1" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" value="{{ old('portion_quantity', 1) }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Venda (AKZ)</label>
                            <input type="number" name="selling_price" required min="0" step="0.01" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" value="{{ old('selling_price', 0) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-4">Modo de Preparo</h3>
                <textarea name="preparation_method" rows="6" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-medium text-slate-600 focus:ring-2 focus:ring-accent transition-all" placeholder="Instruções de confeção...">{{ old('preparation_method') }}</textarea>
            </div>
        </div>

        {{-- Lado Direito: Ingredientes --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Ingredientes da Receita</h3>
                    <button type="button" @click="addItem()" class="bg-accent/10 text-accent px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest hover:bg-accent hover:text-white transition-all">
                        + Adicionar Item
                    </button>
                </div>
                
                <div class="p-8 space-y-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="bg-slate-50/50 rounded-[2rem] p-6 border border-slate-100 relative group animate-in slide-in-from-right-4 duration-300">
                            <button type="button" @click="removeItem(index)" class="absolute -top-2 -right-2 w-8 h-8 bg-white text-rose-500 rounded-full shadow-sm border border-slate-100 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:scale-110">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Produto / Ingrediente</label>
                                    <input type="text" :name="'items[' + index + '][product_name]'" required class="w-full bg-white border-slate-200 rounded-xl px-4 py-2.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" x-model="item.product_name" placeholder="Pesquisar produto...">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Qtd. Líquida</label>
                                    <div class="flex">
                                        <input type="number" :name="'items[' + index + '][quantity_used]'" required min="0" step="0.01" class="w-full bg-white border-slate-200 rounded-l-xl px-4 py-2.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" x-model="item.quantity_used" @input="calculateMetrics(index)">
                                        <select :name="'items[' + index + '][unit]'" class="bg-white border-slate-200 border-l-0 rounded-r-xl px-2 py-2.5 font-semibold text-xs text-slate-500 uppercase" x-model="item.unit">
                                            <option value="kg">kg</option>
                                            <option value="g">g</option>
                                            <option value="L">L</option>
                                            <option value="ml">ml</option>
                                            <option value="un">un</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Preço Unitário</label>
                                    <input type="number" :name="'items[' + index + '][unit_price]'" required min="0" step="0.01" class="w-full bg-white border-slate-200 rounded-xl px-4 py-2.5 font-semibold text-slate-700 focus:ring-2 focus:ring-accent transition-all" x-model="item.unit_price" @input="calculateMetrics(index)">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 pt-4 border-t border-slate-100">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Peso Bruto</label>
                                    <input type="number" :name="'items[' + index + '][gross_weight]'" step="0.01" class="w-full bg-white border-slate-200 rounded-xl px-4 py-2 font-semibold text-slate-700" x-model="item.gross_weight" @input="calculateMetrics(index)">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Peso Líquido</label>
                                    <input type="number" :name="'items[' + index + '][net_weight]'" step="0.01" class="w-full bg-white border-slate-200 rounded-xl px-4 py-2 font-semibold text-slate-700" x-model="item.net_weight" @input="calculateMetrics(index)">
                                </div>
                                <div class="flex flex-col justify-end">
                                    <span class="text-[10px] font-semibold text-slate-300 uppercase mb-1">Fator Correção</span>
                                    <span class="font-semibold text-slate-900" x-text="item.fc.toFixed(2)"></span>
                                </div>
                                <div class="flex flex-col justify-end text-right">
                                    <span class="text-[10px] font-semibold text-slate-300 uppercase mb-1">Custo Subtotal</span>
                                    <span class="font-semibold text-accent text-lg" x-text="item.total_cost.toLocaleString('pt-PT', {minimumFractionDigits: 2}) + ' AKZ'"></span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="items.length === 0" class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="plus" class="w-8 h-8 text-slate-200"></i>
                        </div>
                        <p class="text-slate-400 font-bold">Nenhum ingrediente adicionado</p>
                    </div>
                </div>

                <div class="bg-slate-900 p-8 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] font-semibold text-white/40 uppercase tracking-[0.2em] block mb-1">Custo Total da Receita</span>
                        <div class="text-3xl font-semibold text-white" x-text="totalRecipeCost.toLocaleString('pt-PT', {minimumFractionDigits: 2}) + ' AKZ'"></div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-semibold text-white/40 uppercase tracking-[0.2em] block mb-1">Custo por Porção</span>
                        <div class="text-xl font-semibold text-emerald-400" x-text="costPerPortion.toLocaleString('pt-PT', {minimumFractionDigits: 2}) + ' AKZ'"></div>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-accent text-white py-4 rounded-2xl font-bold shadow-lg shadow-accent/10 hover:scale-105 transition-all">
                    Gravar Ficha Técnica
                </button>
                <a href="{{ route('bom.index') }}" class="bg-white text-slate-400 border border-slate-100 px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition-all">
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function bomForm() {
        return {
            items: [],
            
            get totalRecipeCost() {
                return this.items.reduce((sum, item) => sum + item.total_cost, 0);
            },

            get costPerPortion() {
                const portions = parseFloat(document.getElementsByName('portion_quantity')[0].value) || 1;
                return this.totalRecipeCost / portions;
            },
            
            addItem() {
                this.items.push({
                    product_name: '',
                    quantity_used: 0,
                    gross_weight: 0,
                    net_weight: 0,
                    unit: 'kg',
                    unit_price: 0,
                    fc: 1,
                    total_cost: 0
                });
                setTimeout(() => lucide.createIcons(), 50);
            },
            
            removeItem(index) {
                this.items.splice(index, 1);
            },
            
            calculateMetrics(index) {
                const item = this.items[index];
                const gross = parseFloat(item.gross_weight) || 0;
                const net = parseFloat(item.net_weight) || 0;
                const qty = parseFloat(item.quantity_used) || 0;
                const price = parseFloat(item.unit_price) || 0;
                
                item.fc = net > 0 ? gross / net : 1;
                item.total_cost = qty * price;
            }
        }
    }
</script>
@endpush
