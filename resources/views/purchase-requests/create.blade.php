@extends('layouts.app')

@section('title', 'Novo Pedido de Compra')
@section('header', 'Área de Requisições')

@section('content')
<div class="max-w-7xl mx-auto" x-data="purchaseRequestForm()">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Novo Pedido</h1>
            <p class="text-slate-500 font-medium">Selecione os produtos necessários para a sua área.</p>
        </div>
        <a href="{{ route('purchase-requests.index') }}" class="px-6 py-3 bg-white border border-slate-100 rounded-2xl font-black text-slate-600 hover:text-accent transition-all shadow-sm flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            Voltar à Listagem
        </a>
    </div>

    <form action="{{ route('purchase-requests.store') }}" method="POST" id="mainForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Coluna Principal --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Cabeçalho do Pedido --}}
                <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-accent/10 rounded-xl flex items-center justify-center text-accent">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-lg font-black text-slate-900">Informações Básicas</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Área Solicitante *</label>
                            <select name="area_id" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all @error('area_id') ring-2 ring-rose-500 @enderror" required>
                                <option value="">Selecione a área</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                        {{ $area->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Prioridade *</label>
                            <select name="priority" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" required>
                                <option value="normal">Normal</option>
                                <option value="urgente">Urgente</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Notas ou Justificação</label>
                        <textarea name="notes" rows="3" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all placeholder:text-slate-300" placeholder="Ex: Reposição de stock semanal ou pedido extra para evento...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- Listagem de Itens --}}
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-8 py-5 bg-slate-50/50 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Produtos do Pedido</h3>
                        <button type="button" @click="addItem" class="bg-emerald-500 text-white px-4 py-2 rounded-xl font-black text-xs hover:bg-emerald-600 transition-all flex items-center gap-2">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Adicionar Item
                        </button>
                    </div>

                    <div class="p-8 space-y-4">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="group relative bg-slate-50/50 rounded-2xl p-6 border border-transparent hover:border-slate-100 hover:bg-white transition-all">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                                    <div class="md:col-span-6">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Produto</label>
                                        <select :name="'items[' + index + '][product_id]'" class="w-full bg-white border-none rounded-xl px-4 py-3 font-bold text-slate-700 focus:ring-2 focus:ring-accent shadow-sm" x-model="item.product_id" @change="fetchLastPrice(index)" required>
                                            <option value="">Escolha um produto...</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Qtd.</label>
                                        <input type="number" :name="'items[' + index + '][quantity]'" class="w-full bg-white border-none rounded-xl px-4 py-3 font-bold text-slate-700 focus:ring-2 focus:ring-accent shadow-sm" x-model="item.quantity" min="0.01" step="0.01" required>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Preço Est. (AOA)</label>
                                        <div class="relative">
                                            <input type="number" :name="'items[' + index + '][last_price]'" class="w-full bg-slate-100 border-none rounded-xl px-4 py-3 font-bold text-slate-400 cursor-not-allowed" x-model="item.last_price" step="0.01" readonly>
                                        </div>
                                    </div>
                                    <div class="md:col-span-1 flex justify-end">
                                        <button type="button" @click="removeItem(index)" x-show="items.length > 1" class="p-3 text-slate-300 hover:text-rose-500 transition-colors">
                                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Sidebar de Resumo --}}
            <div class="lg:col-span-1">
                <div class="bg-slate-900 rounded-3xl p-8 shadow-2xl sticky top-8">
                    <h3 class="text-xl font-black text-white mb-8 tracking-tight">Resumo do Pedido</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-bold text-sm">Total de Itens</span>
                            <span class="text-white font-black" x-text="items.length"></span>
                        </div>
                        <div class="w-full h-px bg-slate-800"></div>
                        <div class="flex flex-col">
                            <span class="text-slate-400 font-bold text-sm mb-1">Valor Total Estimado</span>
                            <span class="text-3xl font-black text-white tracking-tight" x-text="formatMoney(calculateTotal())"></span>
                        </div>
                    </div>

                    <div class="bg-slate-800 rounded-2xl p-4 mb-8">
                        <p class="text-[10px] text-slate-500 font-black uppercase tracking-widest mb-2 text-center">Informação</p>
                        <p class="text-xs text-slate-300 text-center leading-relaxed">Este valor é apenas uma estimativa baseada na última compra. O valor final será definido no plano de compras global.</p>
                    </div>

                    <button type="submit" form="mainForm" class="w-full bg-accent text-white py-4 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        Enviar para Validação
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function purchaseRequestForm() {
    return {
        items: [{ product_id: '', quantity: 1, last_price: 0 }],
        
        addItem() {
            this.items.push({ product_id: '', quantity: 1, last_price: 0 });
            this.$nextTick(() => { lucide.createIcons(); });
        },
        
        removeItem(index) {
            this.items.splice(index, 1);
        },
        
        async fetchLastPrice(index) {
            const productId = this.items[index].product_id;
            if (!productId) return;
            
            try {
                const response = await fetch(`/purchase-requests/api/last-price?product_id=${productId}`);
                const data = await response.json();
                this.items[index].last_price = data.last_price || 0;
            } catch (error) {
                console.error('Error fetching price:', error);
            }
        },
        
        calculateTotal() {
            return this.items.reduce((sum, item) => sum + (item.quantity * item.last_price), 0);
        },
        
        formatMoney(value) {
            return new Intl.NumberFormat('pt-AO', { style: 'currency', currency: 'AOA' }).format(value);
        }
    }
}
</script>
@endsection
