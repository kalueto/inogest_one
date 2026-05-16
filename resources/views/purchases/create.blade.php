<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InogestOne - Nova Entrada</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 antialiased">
    <div class="min-h-screen p-8">
        <div class="max-w-3xl mx-auto">
            <header class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('products.index') }}" class="p-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold text-slate-900">Registar Entrada de Stock</h1>
                </div>
            </header>

            <form action="{{ route('purchases.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h2 class="text-sm font-black uppercase tracking-widest text-blue-600 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Dados da Fatura
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Fornecedor</label>
                            <input type="text" name="supplier_name" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border" placeholder="Ex: Alimenta Angola" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nº do Documento</label>
                            <input type="text" name="document_number" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border" placeholder="Ex: FAC-2026-001" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Data de Emissão</label>
                            <input type="date" name="issue_date" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h2 class="text-sm font-black uppercase tracking-widest text-blue-600 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Item & Lote
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Selecionar Produto</label>
                            <select name="product_id" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border bg-white" required>
                                <option value="">Escolha um produto...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Quantidade</label>
                            <input type="number" name="quantity" step="0.01" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border" placeholder="0.00" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Custo Unitário (AKZ)</label>
                            <input type="number" name="unit_cost" step="0.01" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border" placeholder="0.00" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Data de Expiração (Opcional)</label>
                            <input type="date" name="expiration_date" class="w-full border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none p-2 border">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-slate-900 text-white font-bold py-3 rounded-xl hover:bg-blue-600 transition-all shadow-lg flex items-center justify-center gap-2 text-sm uppercase tracking-widest">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Confirmar Entrada
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>