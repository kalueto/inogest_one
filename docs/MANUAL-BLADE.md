# 📘 Manual de Arquitetura Blade - Inogest-One

**Versão:** 2.0  
**Data:** 1 de Abril de 2026  
**Status:** ✅ Atualizado para Blade + Tailwind

---

## 📋 Sumário

1. [Visão Geral](#1-visão-geral)
2. [Stack Tecnológico](#2-stack-tecnológico)
3. [Arquitetura de Frontend](#3-arquitetura-de-frontend)
4. [Estrutura de Views](#4-estrutura-de-views)
5. [Componentes Reutilizáveis](#5-componentes-reutilizáveis)
6. [Padrões de Controller](#6-padrões-de-controller)
7. [Rotas e Middlewares](#7-rotas-e-middlewares)
8. [Exportações](#8-exportações)
9. [Checklist de Implementação](#9-checklist-de-implementação)

---

## 1. Visão Geral

### 1.1 Por Que Blade?

O Inogest-One utiliza **Blade Views** em vez de Inertia + React pelas seguintes razões:

| Vantagem | Descrição |
|----------|-----------|
| **Simplicidade** | Menos complexidade que SPA + API separada |
| **Performance** | Server-side rendering = menor JS no cliente |
| **SEO** | HTML completo indexável por motores de busca |
| **Produtividade** | Desenvolvimento mais rápido (menos boilerplate) |
| **Manutenção** | Código mais coeso (view + controller no mesmo ciclo) |
| **Curva de Aprendizado** | Mais fácil para novos desenvolvedores Laravel |

### 1.2 Quando Usar JavaScript

JavaScript (Alpine.js ou Axios) é usado apenas para:

- Validação de formulários em tempo real
- Modais e dropdowns
- Requisições AJAX pontuais (ex: autocomplete)
- Animações e interatividade leve

---

## 2. Stack Tecnológico

### 2.1 Backend

| Componente | Tecnologia | Versão |
|------------|------------|--------|
| Framework | Laravel | 13.x |
| Linguagem | PHP | 8.3+ |
| ORM | Eloquent | Nativo |
| Template Engine | Blade | Nativo |
| Autenticação | Laravel Breeze | Nativo |
| Multi-Tenant | stancl/tenancy | 3.x |

### 2.2 Frontend

| Componente | Tecnologia | Versão |
|------------|------------|--------|
| Template Engine | Blade | Nativo |
| Build Tool | Vite | 5.x+ |
| CSS Framework | Tailwind CSS | 4.x |
| JavaScript | Alpine.js | 3.x+ (opcional) |
| Ícones | Heroicons / SVG | - |

### 2.3 Infraestrutura

| Componente | Tecnologia | Versão |
|------------|------------|--------|
| Container | Docker + Sail | Nativo |
| Banco de Dados | MySQL | 8.4 |
| Cache/Filas | Redis | 7-alpine |

---

## 3. Arquitetura de Frontend

### 3.1 Topologia

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Network (sail)                    │
│                                                             │
│  ┌──────────────────┐      ┌──────────────────┐            │
│  │   Laravel App    │─────▶│     MySQL        │            │
│  │   (PHP 8.3+)     │      │   (Banco de      │            │
│  │   - Blade Views  │      │    Dados)        │            │
│  │   - API REST     │      └──────────────────┘            │
│  │   - Filas        │                                      │
│  │   - Scheduler    │      ┌──────────────────┐            │
│  └────────┬─────────┘      │      Redis        │            │
│           │                │   - Cache         │            │
│           ├───────────────▶│   - Sessões       │            │
│           │                │   - Filas         │            │
│           │                └──────────────────┘            │
└─────────────────────────────────────────────────────────────┘
         ▲
         │ 80
         │
    ┌────┴─────┐
    │  Nginx   │ (Proxy Reverso - Sail)
    └──────────┘
```

### 3.2 Fluxo de Requisição

```
1. Browser → GET /products
              │
2. Router → web.php → ProductController@index
              │
3. Controller → Product::all()
              │
4. Controller → return view('products.index', compact('products'))
              │
5. Blade → Renderiza HTML com Tailwind
              │
6. Response → HTML completo para o browser
```

---

## 4. Estrutura de Views

### 4.1 Diretórios

```
resources/views/
├── layouts/
│   └── app.blade.php          → Layout principal
├── components/
│   ├── alert.blade.php        → Alertas de sucesso/erro
│   ├── card.blade.php         → Card para KPIs
│   ├── modal.blade.php        → Modal reutilizável
│   ├── badge.blade.php        → Badge de status
│   └── button.blade.php       → Botões estilizados
├── dashboard.blade.php        → Dashboard principal
├── welcome.blade.php          → Landing page
├── products/
│   ├── index.blade.php        → Listagem
│   ├── create.blade.php       → Formulário de criação
│   ├── edit.blade.php         → Formulário de edição
│   └── pdf.blade.php          → Template para PDF
├── movements/
│   ├── index.blade.php        → Histórico
│   └── create.blade.php       → Nova movimentação
├── invoices/
│   ├── index.blade.php        → Listagem de faturas
│   ├── show.blade.php         → Detalhes da fatura
│   └── create.blade.php       → Entrada de fatura
└── auth/
    ├── login.blade.php        → Login
    ├── register.blade.php     → Registro
    └── forgot-password.blade.php
```

### 4.2 Layout Principal (app.blade.php)

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inogest-One')</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    {{-- Vite (Tailwind + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex">
        
        {{-- Sidebar Fixa --}}
        <aside class="w-72 bg-slate-900 text-white flex flex-col sticky top-0 h-screen shadow-2xl">
            {{-- Logo --}}
            <div class="p-8 text-2xl font-black border-b border-slate-800 tracking-tighter">
                INOGEST<span class="text-blue-500">ONE</span>
            </div>

            {{-- Navegação --}}
            <nav class="flex-1 px-4 py-8 space-y-3">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center p-4 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="font-bold">Dashboard</span>
                </a>
                
                <a href="{{ route('products.index') }}" 
                   class="flex items-center p-4 rounded-xl {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="font-bold">Produtos</span>
                </a>

                <a href="{{ route('movements.index') }}" 
                   class="flex items-center p-4 rounded-xl {{ request()->routeIs('movements.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition-all">
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span class="font-bold">Movimentações</span>
                </a>
            </nav>

            {{-- Perfil do Usuário --}}
            <div class="p-6 border-t border-slate-800">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-blue-400">{{ Auth::user()->tenant->name ?? 'OKAL Solutions' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Conteúdo Principal --}}
        <main class="flex-1 flex flex-col min-w-0">
            
            {{-- Header --}}
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-10 sticky top-0 z-10">
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest">
                    @yield('header', 'Visão Geral')
                </h2>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center text-slate-400 hover:text-red-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="ml-2 text-sm font-bold">Sair</span>
                    </button>
                </form>
            </header>

            {{-- Conteúdo --}}
            <div class="p-10">
                @include('components.alert')
                @yield('content')
            </div>
            
        </main>
    </div>
    
    @stack('scripts')
</body>
</html>
```

---

## 5. Componentes Reutilizáveis

### 5.1 Alertas

```blade
{{-- resources/views/components/alert.blade.php --}}

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('error') }}
    </div>
@endif

@if(session('warning'))
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl mb-6 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        {{ session('warning') }}
    </div>
@endif
```

### 5.2 Cards de KPI

```blade
{{-- resources/views/components/card.blade.php --}}
@props(['title', 'value', 'icon', 'color' => 'blue', 'subtitle' => null])

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $value }}</p>
            @if($subtitle)
                <p class="text-xs text-slate-400 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        <div class="w-12 h-12 rounded-xl bg-{{ $color }}-100 flex items-center justify-center text-{{ $color }}-600">
            {{ $icon }}
        </div>
    </div>
</div>
```

**Uso:**
```blade
<x-card 
    title="Total de Produtos" 
    :value="$totalProducts" 
    color="blue"
    subtitle="Produtos cadastrados">
    <x-slot name="icon">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    </x-slot>
</x-card>
```

### 5.3 Badge de Status

```blade
{{-- resources/views/components/badge.blade.php --}}
@props(['color' => 'gray', 'size' => 'md'])

@php
$sizeClasses = [
    'sm' => 'px-2 py-0.5 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-1.5 text-base',
];

$colorClasses = [
    'green' => 'bg-green-100 text-green-800',
    'red' => 'bg-red-100 text-red-800',
    'yellow' => 'bg-yellow-100 text-yellow-800',
    'blue' => 'bg-blue-100 text-blue-800',
    'gray' => 'bg-gray-100 text-gray-800',
    'purple' => 'bg-purple-100 text-purple-800',
];
@endphp

<span class="inline-flex items-center font-medium rounded-full {{ $sizeClasses[$size] }} {{ $colorClasses[$color] }}">
    {{ $slot }}
</span>
```

**Uso:**
```blade
<x-badge color="green">Ativo</x-badge>
<x-badge color="red">Inativo</x-badge>
<x-badge color="yellow" size="lg">Pendente</x-badge>
```

---

## 6. Padrões de Controller

### 6.1 CRUD Completo

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Listagem (Index)
     */
    public function index()
    {
        $products = Product::withSum('lots', 'current_quantity')
            ->orderBy('name')
            ->paginate(20);

        return view('products.index', compact('products'));
    }

    /**
     * Formulário de Criação (Create)
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Armazenar (Store)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'barcode'   => 'nullable|string|unique:products',
            'unit'      => 'required|string|max:10',
            'min_stock' => 'required|numeric|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produto registado com sucesso!');
    }

    /**
     * Detalhes (Show)
     */
    public function show(Product $product)
    {
        $product->load(['lots' => function($q) {
            $q->where('current_quantity', '>', 0)
              ->orderBy('expiration_date');
        }]);

        return view('products.show', compact('product'));
    }

    /**
     * Formulário de Edição (Edit)
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Atualizar (Update)
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'barcode'   => 'nullable|string|unique:products,barcode,' . $product->id,
            'unit'      => 'required|string|max:10',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remover (Destroy)
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produto removido com sucesso!');
    }

    /**
     * Saída de Stock (Withdraw)
     */
    public function withdraw(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity'  => 'required|numeric|min:0.01',
            'reference' => 'required|string|max:255',
        ]);

        try {
            $this->stockService->removeStock(
                $product->id,
                $validated['quantity'],
                $validated['reference'],
                Auth::id()
            );

            return redirect()->back()
                ->with('success', "Saída de {$validated['quantity']} {$product->unit} registada.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro: ' . $e->getMessage())
                ->withInput();
        }
    }
}
```

---

## 7. Rotas e Middlewares

### 7.1 Web Routes

```php
// routes/web.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Rota Pública
Route::get('/', function () {
    return view('welcome');
});

// Rotas Protegidas
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produtos (CRUD completo)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    
    // Saída de Stock
    Route::post('/products/{product}/withdraw', [ProductController::class, 'withdraw'])->name('products.withdraw');

    // Movimentações
    Route::get('/movements', [MovementController::class, 'index'])->name('movements.index');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rotas de Autenticação
require __DIR__.'/auth.php';
```

### 7.2 Middleware de Tenant

```php
// app/Http/Middleware/InitializeTenancy.php

public function handle(Request $request, Closure $next): Response
{
    if (!app()->runningInConsole() && $request->hasSession()) {
        $tenantId = session('tenant_id');
        
        if ($tenantId) {
            $tenant = Tenant::findOrFail($tenantId);
            tenancy()->initialize($tenant);
        }
    }
    
    return $next($request);
}
```

---

## 8. Exportações

### 8.1 CSV

```php
public function exportCsv()
{
    $products = Product::with('lots')->get();
    
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="produtos_' . now()->format('Y-m-d') . '.csv"',
    ];
    
    $callback = function() use ($products) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['ID', 'Nome', 'Barcode', 'Unidade', 'Stock', 'Mínimo', 'Status']);
        
        foreach ($products as $product) {
            fputcsv($file, [
                $product->id,
                $product->name,
                $product->barcode,
                $product->unit,
                $product->stock,
                $product->min_stock,
                $product->is_active ? 'Ativo' : 'Inativo'
            ]);
        }
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
}
```

### 8.2 Excel

```bash
composer require maatwebsite/excel
```

```php
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

public function exportExcel()
{
    return Excel::download(new ProductsExport, 'produtos.xlsx');
}
```

### 8.3 PDF

```bash
composer require barryvdh/laravel-dompdf
```

```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPdf()
{
    $products = Product::all();
    $pdf = Pdf::loadView('products.pdf', compact('products'));
    return $pdf->download('produtos.pdf');
}
```

---

## 9. Checklist de Implementação

### Módulo de Produtos

- [ ] Model Product com relacionamentos
- [ ] Migration products
- [ ] ProductController (CRUD completo)
- [ ] Views: index, create, edit, show
- [ ] Validações (Form Request)
- [ ] Componente de alerta
- [ ] Componente de card
- [ ] Rotas configuradas

### Módulo de Movimentações

- [ ] Model Movement
- [ ] Migration movements
- [ ] MovementController
- [ ] View index com filtros
- [ ] Service de entrada/saída

### Módulo de Faturas

- [ ] Models Invoice e InvoiceItem
- [ ] Migrations
- [ ] InvoiceController
- [ ] Service de criação transacional
- [ ] Views de entrada de fatura

### Exportações

- [ ] Export CSV nativo
- [ ] Export Excel (Maatwebsite)
- [ ] Export PDF (DomPDF)
- [ ] View de seleção de formato

---

## 📞 Suporte

**Documentação Principal:** [ARQUITETURA.md](./ARQUITETURA.md)  
**Estrutura:** [ESTRUTURA.md](./ESTRUTURA.md)  
**Setup:** [INICIALIZACAO.md](./INICIALIZACAO.md)

---

**Criado em:** 1 de Abril de 2026  
**Autor:** Olimpiokalueto  
**Versão:** 2.0 (Blade)
