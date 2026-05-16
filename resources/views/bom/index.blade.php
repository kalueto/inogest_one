@extends('layouts.app')

@section('header', 'Fichas Técnicas (BOM)')

@section('content')
    <div class="mb-6 flex justify-end gap-3">
        <a href="{{ route('bom.import.form') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2.5 px-5 rounded-xl transition-all shadow-sm">
            Importar Excel
        </a>
        <a href="{{ route('bom.export') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 px-5 rounded-xl transition-all shadow-sm">
            Exportar
        </a>
        <a href="{{ route('bom.create') }}" class="bg-accent hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-all shadow-sm">
            Nova Ficha
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 rounded-xl mb-6">
            {{ session('warning') }}
        </div>
    @endif

    @if(session('import_errors') && is_array(session('import_errors')))
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl mb-6">
            <p class="font-semibold mb-2">Erros na importação:</p>
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Filtros -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-6 p-6">
        <form method="GET" action="{{ route('bom.index') }}" class="grid grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Buscar por nome..." value="{{ request('search') }}" class="border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-accent focus:border-accent">
            
            <select name="category" class="border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-accent focus:border-accent">
                <option value="">Todas Categorias</option>
                @foreach(\App\Models\BillOfMaterials::CATEGORIES as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="area_id" class="border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-accent focus:border-accent">
                <option value="">Todas Áreas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-slate-600 hover:bg-slate-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-all">
                Filtrar
            </button>
        </form>
    </div>

    <!-- Lista de Fichas -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($boms as $bom)
                    <div class="border border-slate-200 rounded-2xl p-5 hover:shadow-lg hover:border-accent/30 transition-all">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="font-semibold text-lg text-slate-900">{{ $bom->name }}</h3>
                            <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">{{ $bom->category }}</span>
                        </div>
                        
                        <div class="text-sm text-slate-600 space-y-2 mb-4">
                            <p class="flex items-center gap-2"><span class="font-medium">{{ $bom->portion_quantity }} porções</span></p>
                            <p class="flex items-center gap-2"><span>Custo: <span class="font-semibold">{{ number_format($bom->total_cost, 2) }} Kz</span></span></p>
                            <p class="flex items-center gap-2"><span>Venda: <span class="font-semibold">{{ number_format($bom->selling_price, 2) }} Kz</span></span></p>
                            <p class="flex items-center gap-2"><span>Margem: <span class="font-semibold text-green-600">{{ number_format($bom->profit_margin, 1) }}%</span></span></p>
                            <p class="flex items-center gap-2"><span>{{ $bom->items->count() }} ingredientes</span></p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('bom.show', $bom) }}" class="flex-1 bg-accent hover:bg-blue-700 text-white text-center py-2 px-3 rounded-xl text-sm font-semibold transition-all">
                                Ver
                            </a>
                            <a href="{{ route('bom.edit', $bom) }}" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white text-center py-2 px-3 rounded-xl text-sm font-semibold transition-all">
                                Editar
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div class="text-slate-400 mb-2">
                            <i data-lucide="clipboard-list" class="w-16 h-16 mx-auto mb-4 opacity-50"></i>
                        </div>
                        <p class="text-slate-500 font-medium">Nenhuma ficha técnica encontrada.</p>
                        <a href="{{ route('bom.create') }}" class="inline-block mt-4 text-accent hover:underline font-semibold">Criar primeira ficha técnica</a>
                    </div>
                @endforelse
            </div>

            @if($boms->hasPages())
                <div class="mt-6">
                    {{ $boms->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
