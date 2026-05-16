@extends('layouts.app')

@section('title', 'Nova Requisição Interna')

@section('header', 'Criar Requisição')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-8">
        <a href="{{ route('internal-requests.index') }}" class="text-xs font-bold text-slate-500 hover:text-accent flex items-center transition-colors mb-3 uppercase tracking-widest group">
            <i data-lucide="arrow-left" class="w-3 h-3 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Voltar às Requisições
        </a>
        <h1 class="text-3xl font-semibold text-slate-900 tracking-tight">Nova Requisição Interna</h1>
        <p class="text-slate-500 mt-1">Preencha os itens necessários para o seu departamento.</p>
    </div>

    @if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-6 rounded-2xl flex items-center gap-4">
        <i data-lucide="alert-octagon" class="w-6 h-6 text-rose-500"></i>
        <p class="text-sm font-bold">{{ session('error') }}</p>
    </div>
    @endif

    <form action="{{ route('internal-requests.store') }}" method="POST" id="requestForm" class="space-y-8">
        @csrf
        
        {{-- Dados da Área --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 p-8 md:p-12">
            <div class="grid grid-cols-1 gap-8">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Área Solicitante *</label>
                    <div class="relative group">
                        <select name="area_id" required
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all outline-none font-semibold text-slate-700 bg-slate-50 group-hover:bg-white">
                            <option value="">Selecione a área...</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                    {{ $area->name }}
                                    @if($area->responsible)
                                        - Resp: {{ $area->responsible }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="map-pin" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5 group-hover:text-accent transition-colors"></i>
                    </div>
                    @error('area_id')
                        <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Lista de Itens --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 p-8 md:p-12">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-[0.2em]">Itens Solicitados</h3>
                <button type="button" onclick="addItem()" class="text-xs font-semibold text-accent hover:text-blue-700 flex items-center gap-2 uppercase tracking-widest transition-colors">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Adicionar Produto
                </button>
            </div>

            <div id="itemsContainer" class="space-y-4">
                {{-- Linha de Item (Template) --}}
                <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-slate-50 p-6 rounded-2xl border border-slate-100 relative group">
                    <div class="md:col-span-6">
                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Produto</label>
                        <select name="items[0][product_id]" required class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-semibold text-sm">
                            <option value="">Seleccionar Produto</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Stock: {{ number_format($p->stock, 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Qtd</label>
                        <input type="number" step="0.01" name="items[0][quantity]" required class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-bold text-sm" placeholder="0">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Observações</label>
                        <input type="text" name="items[0][notes]" class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-bold text-sm" placeholder="Opcional">
                    </div>
                    <div class="md:col-span-1 flex justify-center">
                        <button type="button" class="text-slate-300 hover:text-rose-500 transition-colors" onclick="this.closest('.item-row').remove()">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notas Gerais --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 p-8 md:p-12">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Notas Gerais / Justificação</label>
            <textarea name="notes" rows="4" class="w-full p-6 bg-slate-50 border border-slate-200 rounded-3xl outline-none focus:border-accent font-semibold text-slate-700" placeholder="Descreva brevemente a finalidade deste pedido..."></textarea>
        </div>

        {{-- Acções --}}
        <div class="flex flex-col md:flex-row gap-4">
            <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white font-semibold py-5 rounded-[2rem] shadow-lg transition-all flex items-center justify-center gap-3 active:scale-95">
                <i data-lucide="send" class="w-5 h-5"></i>
                Submeter Requisição
            </button>
            <a href="{{ route('internal-requests.index') }}" class="px-10 py-5 bg-white border border-slate-200 text-slate-500 font-bold rounded-[2rem] hover:bg-slate-50 transition-all text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;
    const products = {!! json_encode($products) !!};

    function addItem() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-slate-50 p-6 rounded-2xl border border-slate-100 relative group animate-in fade-in slide-in-from-top-4 duration-300';
        
        let options = '<option value="">Seleccionar Produto</option>';
        products.forEach(p => {
            options += `<option value="${p.id}">${p.name} (Stock: ${parseFloat(p.stock).toFixed(0)})</option>`;
        });

        row.innerHTML = `
            <div class="md:col-span-6">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Produto</label>
                <select name="items[${itemIndex}][product_id]" required class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-bold text-sm">
                    ${options}
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Qtd</label>
                <input type="number" step="0.01" name="items[${itemIndex}][quantity]" required class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-black text-sm" placeholder="0">
            </div>
            <div class="md:col-span-3">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Observações</label>
                <input type="text" name="items[${itemIndex}][notes]" class="w-full p-3 bg-white border border-slate-200 rounded-xl outline-none focus:border-accent font-bold text-sm" placeholder="Opcional">
            </div>
            <div class="md:col-span-1 flex justify-center">
                <button type="button" class="text-slate-300 hover:text-rose-500 transition-colors" onclick="this.closest('.item-row').remove()">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </button>
            </div>
        `;
        
        container.appendChild(row);
        itemIndex++;
        lucide.createIcons();
    }

    document.getElementById('requestForm').addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length === 0) {
            e.preventDefault();
            alert('Adicione pelo menos um item à requisição.');
        }
    });
</script>
@endsection
