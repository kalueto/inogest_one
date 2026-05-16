# 📘 Documentação de Arquitetura Técnica - Inogest-One

**Versão:** 1.0  
**Data:** 30 de Março de 2026  
**Status:** Em Desenvolvimento

---

## 📋 Índice

1. [Visão Geral do Sistema](#1-visão-geral-do-sistema)
2. [Stack Tecnológico](#2-stack-tecnológico)
3. [Arquitetura de Infraestrutura](#3-arquitetura-de-infraestrutura)
4. [Modelo de Dados - 23 Entidades](#4-modelo-de-dados---23-entidades)
5. [Arquitetura SaaS Multi-Tenant](#5-arquitetura-saas-multi-tenant)
6. [Módulos Funcionais](#6-módulos-funcionais)
7. [Inteligência Industrial e Automação](#7-inteligência-industrial-e-automação)
8. [Segurança e Controle de Acesso](#8-segurança-e-controle-de-acesso)
9. [Plano de Implementação](#9-plano-de-implementação)

---

## 1. Visão Geral do Sistema

O **Inogest-One** é um sistema SaaS de gestão industrial focado em controle de estoque, produção e inteligência preditiva para economatos e centros de produção. O sistema permite:

- ✅ Controle de estoque por lotes com rastreabilidade completa
- ✅ Gestão de fichas técnicas (BOM) e produção
- ✅ Conciliação de vendas e inventários de turno
- ✅ Previsão de consumo e sugestão de compras via IA
- ✅ Multi-empresas (tenants) com isolamento de dados

### Princípios Arquiteturais

| Princípio | Descrição |
|-----------|-----------|
| **Propriedade Total** | Código 100% proprietário, sem dependência de plataformas third-party |
| **Custo Zero de IA** | Uso de ferramentas open-source (Tesseract, Ollama, Groq free-tier) |
| **Isolamento SaaS** | Cada tenant vê apenas seus dados via schemas ou tenant_id |
| **Paridade Dev/Prod** | Docker garante mesmo ambiente em todas as fases |
| **Performance Industrial** | Transações atômicas, cache estratégico e filas assíncronas |

---

## 2. Stack Tecnológico

### 2.1 Backend

| Componente | Tecnologia | Versão | Finalidade |
|------------|------------|--------|------------|
| **Framework** | Laravel | 13.x | Motor de API REST e regras de negócio |
| **Linguagem** | PHP | 8.3+ | Lógica de negócio |
| **ORM** | Eloquent | Nativo | Mapeamento objeto-relacional |
| **Autenticação** | Laravel Sanctum | Nativo | API Tokens e sessões |
| **Multi-Tenant** | stancl/tenancy | 3.x | Isolamento de dados por empresa |
| **Filas** | Laravel Queue | Nativo | Processamento assíncrono |
| **Cache** | Redis | 7.x+ | Sessões, cache de consumo, rate limiting |

### 2.2 Frontend

| Componente | Tecnologia | Versão | Finalidade |
|------------|------------|--------|------------|
| **Template Engine** | Blade | Nativo (Laravel 13) | Views server-side renderizadas |
| **Build Tool** | Vite | 5.x+ | Bundling de CSS/JS e HMR |
| **CSS Framework** | Tailwind CSS | 4.x | Estilização utilitária |
| **JavaScript** | Alpine.js | 3.x+ | Interatividade leve (opcional) |
| **HTTP Client** | Axios | 1.x+ | Requisições AJAX (quando necessário) |
| **Ícones** | Heroicons / SVG inline | - | Ícones na UI |

### 2.3 Infraestrutura e DevOps

| Componente | Tecnologia | Versão | Finalidade |
|------------|------------|--------|------------|
| **Containerização** | Docker + Docker Compose | 24.x+ | Isolamento de serviços |
| **Orquestrador Local** | Laravel Sail | Nativo | Desenvolvimento local |
| **Banco de Dados** | PostgreSQL | 16.x | Armazenamento relacional |
| **Cache/Filas** | Redis | 7.x | Cache e message broker |
| **Web Server** | Nginx (via Sail) | 1.x | Reverse proxy e static files |

### 2.4 Inteligência e Automação

| Componente | Tecnologia | Versão | Finalidade |
|------------|------------|--------|------------|
| **OCR** | Tesseract OCR | 5.x | Extração de dados de faturas |
| **IA Local** | Ollama + Llama 3 | - | Sugestão de compras |
| **IA Cloud (Free)** | Groq API | - | Processamento NLP gratuito |
| **Relatórios PDF** | Spatie Browsershot | 4.x | Geração de PDFs |
| **Export Excel** | Laravel Excel | 3.x | Planilhas XLS/CSV |

---

## 3. Arquitetura de Infraestrutura

### 3.1 Topologia de Containers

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
│           │                                                 │
│           │                ┌──────────────────┐            │
│           └───────────────▶│   Mailpit        │            │
│                            │   (SMTP Dev)     │            │
│                            └──────────────────┘            │
└─────────────────────────────────────────────────────────────┘
         ▲
         │ 80
         │
    ┌────┴─────┐
    │  Nginx   │ (Proxy Reverso - Sail)
    └──────────┘
```

**Nota:** A arquitetura usa **Blade Views** com renderização server-side, eliminando a necessidade de um frontend SPA separado. O Vite compila apenas os assets CSS/JS necessários.

### 3.2 Docker Compose (Estrutura Implementada)

```yaml
version: '3.8'

services:
    # Backend Laravel
    laravel.test:
        image: sail-8.5/app
        ports:
            - '80:80'
        volumes:
            - '.:/var/www/html'
        networks:
            - sail
        depends_on:
            - mysql
            - redis
        environment:
            - DB_CONNECTION=mysql
            - DB_HOST=mysql
            - DB_PORT=3306
            - DB_DATABASE=inogest_one
            - DB_USERNAME=sail
            - DB_PASSWORD=password
            - REDIS_HOST=redis

    # Banco de Dados MySQL
    mysql:
        image: mysql:8.4
        ports:
            - '3306:3306'
        volumes:
            - 'sail-mysql:/var/lib/mysql'
        environment:
            - MYSQL_DATABASE=inogest_one
            - MYSQL_USER=sail
            - MYSQL_PASSWORD=password

    # Cache e Filas
    redis:
        image: redis:7-alpine
        ports:
            - '6379:6379'
        volumes:
            - 'sail-redis:/data'

    # Worker de Filas
    worker:
        image: sail-8.5/app
        command: php artisan queue:work --sleep=5 --tries=3
        volumes:
            - '.:/var/www/html'
        networks:
            - sail

    # Scheduler (Tarefas Agendadas)
    scheduler:
        image: sail-8.5/app
        command: php artisan schedule:work
        volumes:
            - '.:/var/www/html'
        networks:
            - sail
```

> **Nota:** Optamos pelo **MySQL 8.4** em vez de PostgreSQL porque:
> - A estratégia multi-tenant será via `tenant_id` (não requer schemas)
> - MySQL 8.4 oferece performance excelente para o caso de uso
> - Menor curva de aprendizado para a equipe
> - `stancl/tenancy` funciona perfeitamente com MySQL

---

## 4. Arquitetura de Frontend (Blade + Tailwind)

### 4.1 Estrutura de Views

```
resources/views/
├── layouts/
│   └── app.blade.php          → Layout principal (sidebar + header)
├── components/
│   ├── alert.blade.php        → Componente de alerta
│   ├── modal.blade.php        → Modal reutilizável
│   └── card.blade.php         → Card para KPIs
├── dashboard.blade.php        → Dashboard principal
├── products/
│   └── index.blade.php        → Listagem de produtos
├── movements/
│   └── index.blade.php        → Histórico de movimentações
└── welcome.blade.php          → Landing page pública
```

### 4.2 Layout Principal (app.blade.php)

O layout segue o padrão:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inogest-One</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex">
        <!-- Sidebar Fixa -->
        <aside class="w-72 bg-slate-900 text-white flex flex-col sticky top-0 h-screen">
            <!-- Logo, Navegação, Perfil do Usuário -->
        </aside>

        <!-- Conteúdo Principal -->
        <main class="flex-1 flex flex-col min-w-0">
            <!-- Header com Título e Logout -->
            <header class="h-20 bg-white border-b flex items-center justify-between px-10">
                <!-- Conteúdo do Header -->
            </header>

            <!-- Slot de Conteúdo -->
            <div class="p-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
```

### 4.3 Componentes Reutilizáveis

**Alertas:**
```blade
{{-- resources/views/components/alert.blade.php --}}
@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6">
        {{ session('error') }}
    </div>
@endif
```

**Cards de KPI:**
```blade
{{-- resources/views/components/card.blade.php --}}
@props(['title', 'value', 'icon', 'color' => 'blue'])

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $value }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-{{ $color }}-100 flex items-center justify-center">
            {{ $icon }}
        </div>
    </div>
</div>
```

### 4.4 Padrão de Controllers com Blade

```php
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withSum('lots', 'current_quantity')
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:10',
            'min_stock' => 'required|numeric|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produto registado com sucesso!');
    }
}
```

### 4.5 Vantagens da Abordagem Blade

| Vantagem | Descrição |
|----------|-----------|
| **Simplicidade** | Menos complexidade que SPA + API separada |
| **Performance** | Server-side rendering = menor JS no cliente |
| **SEO** | HTML completo indexável por motores de busca |
| **Produtividade** | Desenvolvimento mais rápido (menos boilerplate) |
| **Manutenção** | Código mais coeso (view + controller no mesmo ciclo) |
| **Curva de Aprendizado** | Mais fácil para novos desenvolvedores Laravel |

---

## 5. Modelo de Dados - 23 Entidades

### 5.1 Diagrama Entidade-Relacionamento (Agrupado por Domínio)

```
┌─────────────────────────────────────────────────────────────────────┐
│                     CORE DE GESTÃO E ADMINISTRAÇÃO                  │
├─────────────────────────────────────────────────────────────────────┤
│  Tenant ──────< User >────── Profile                                │
│     │            │                                                  │
│     │            └──────< Area                                      │
│     │                                                               │
│     └──────< Settings                                               │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────┐
│                  ESTOQUE E MOVIMENTAÇÃO INDUSTRIAL                  │
├─────────────────────────────────────────────────────────────────────┤
│  Product ──────< Lot ──────< Movement                               │
│      │            │              │                                  │
│      │            │              └──────< Loss                      │
│      │            │                                                  │
│      │            └──────< InvoiceItem >────── Invoice              │
│      │                                                               │
│      └──────< InternalRequisition                                   │
│                                                               │
│      └──────< ProductionStock                                     │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────┐
│                    PRODUÇÃO E FICHAS TÉCNICAS (BOM)                 │
├─────────────────────────────────────────────────────────────────────┤
│  BillOfMaterials ──────< BOMItem >────── Product                    │
│         │                                                           │
│         └──────< ProductionAudit                                    │
│                                                               │
│  ShiftInventory                                                     │
│      │                                                              │
│      └──────< DailySalesMap                                         │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────┐
│                    FINANCEIRO E COMPRAS                             │
├─────────────────────────────────────────────────────────────────────┤
│  Balance                                                            │
│      │                                                              │
│  CashBox                                                            │
│      │                                                              │
│  Supplier ──────< SupplierHistory                                   │
│      │                                                              │
│      └──────< Invoice                                               │
│                                                               │
│  PurchasePlan                                                       │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────┐
│                    INTELIGÊNCIA E PERFORMANCE                       │
├─────────────────────────────────────────────────────────────────────┤
│  ConsumptionCache                                                   │
└─────────────────────────────────────────────────────────────────────┘
```

---

### 4.2 Catálogo Completo de Entidades

#### **DOMÍNIO 1: Core de Gestão e Administração**

| # | Entidade | Tabela | Descrição | Campos Principais |
|---|----------|--------|-----------|-------------------|
| 1 | **Tenant** | `tenants` | Empresa assinante do SaaS | `id`, `name`, `subdomain`, `status`, `plan`, `subscription_expires_at` |
| 2 | **User** | `users` | Utilizadores do sistema | `id`, `tenant_id`, `name`, `email`, `password`, `role`, `is_active` |
| 3 | **Profile** | `profiles` | Perfis de acesso | `id`, `name`, `permissions` (JSON), `tenant_id` |
| 4 | **Area** | `areas` | Centros de custo/localização | `id`, `tenant_id`, `name`, `type` (Cozinha, Bar, Armazém), `is_active` |
| 5 | **Settings** | `settings` | Configurações globais da empresa | `id`, `tenant_id`, `logo`, `nif`, `colors`, `address`, `phone` |

---

#### **DOMÍNIO 2: Estoque e Movimentação Industrial**

| # | Entidade | Tabela | Descrição | Campos Principais |
|---|----------|--------|-----------|-------------------|
| 6 | **Product** | `products` | Catálogo de insumos e produtos | `id`, `tenant_id`, `name`, `barcode`, `unit`, `min_stock`, `is_active` |
| 7 | **Lot** | `lots` | Lotes de produtos com validade | `id`, `tenant_id`, `invoice_id`, `product_id`, `internal_code`, `initial_quantity`, `current_quantity`, `unit_cost`, `expiration_date` |
| 8 | **Movement** | `movements` | Histórico de entradas/saídas | `id`, `tenant_id`, `product_id`, `lot_id`, `type` (in/out/loss/adjust), `quantity`, `balance_after`, `reference`, `user_id` |
| 9 | **Loss** | `losses` | Registro de estragos/roubos/desperdício | `id`, `tenant_id`, `product_id`, `lot_id`, `quantity`, `reason`, `documented_evidence`, `user_id` |
| 10 | **Invoice** | `invoices` | Cabeçalho de documento de compra | `id`, `tenant_id`, `supplier_name`, `document_number`, `issue_date`, `total_amount`, `created_by` |
| 11 | **InvoiceItem** | `invoice_items` | Itens vinculados a uma fatura | `id`, `tenant_id`, `invoice_id`, `product_id`, `quantity`, `unit_price`, `total_price` |
| 12 | **InternalRequisition** | `internal_requisitions` | Requisições entre áreas | `id`, `tenant_id`, `requesting_area_id`, `fulfilling_area_id`, `status`, `requested_by`, `approved_by` |
| 13 | **ProductionStock** | `production_stock` | Estoque intermediário alocado à produção | `id`, `tenant_id`, `area_id`, `product_id`, `allocated_quantity`, `consumed_quantity` |

---

#### **DOMÍNIO 3: Produção e Fichas Técnicas (BOM)**

| # | Entidade | Tabela | Descrição | Campos Principais |
|---|----------|--------|-----------|-------------------|
| 14 | **BillOfMaterials** | `bill_of_materials` | Ficha técnica do produto final | `id`, `tenant_id`, `name`, `final_product_id`, `yield`, `standard_cost`, `version`, `is_active` |
| 15 | **BOMItem** | `bom_items` | Ingredientes e insumos da ficha | `id`, `tenant_id`, `bom_id`, `product_id`, `quantity`, `unit`, `waste_percentage` |
| 16 | **ProductionAudit** | `production_audits` | Auditoria de rendimento e desvios | `id`, `tenant_id`, `bom_id`, `planned_quantity`, `actual_quantity`, `variance`, `variance_reason`, `audited_by` |
| 17 | **ShiftInventory** | `shift_inventories` | Inventário de turno (Abertura/Fecho) | `id`, `tenant_id`, `area_id`, `shift_type` (A/B/C), `opening_quantities` (JSON), `closing_quantities` (JSON), `opened_by`, `closed_by` |
| 18 | **DailySalesMap** | `daily_sales_maps` | Mapa de vendas diárias para conciliação | `id`, `tenant_id`, `area_id`, `date`, `sales_quantities` (JSON), `theoretical_consumption` (JSON), `variance` (JSON) |

---

#### **DOMÍNIO 4: Financeiro e Compras**

| # | Entidade | Tabela | Descrição | Campos Principais |
|---|----------|--------|-----------|-------------------|
| 19 | **Balance** | `balances` | Controle de saldos bancários/cartão | `id`, `tenant_id`, `account_type` (Banco/Cartão), `institution_name`, `current_balance`, `last_reconciliation` |
| 20 | **CashBox** | `cash_boxes` | Dinheiro vivo para compras informais | `id`, `tenant_id`, `name`, `current_balance`, `responsible_user_id` |
| 21 | **Supplier** | `suppliers` | Cadastro de fornecedores | `id`, `tenant_id`, `name`, `nif`, `bank_name`, `bank_account`, `contact_email`, `contact_phone`, `is_active` |
| 22 | **SupplierHistory** | `supplier_history` | Histórico de eventos e performance | `id`, `tenant_id`, `supplier_id`, `event_type` (Avaliação, Ocorrência, Contrato), `description`, `rating`, `occurred_at` |
| 23 | **PurchasePlan** | `purchase_plans` | Plano de solicitações e aprovação | `id`, `tenant_id`, `requested_by`, `status` (Pendente/Aprovado/Rejeitado), `total_estimated_cost`, `approved_by`, `purchase_order_number` |

---

#### **DOMÍNIO 5: Inteligência e Performance**

| # | Entidade | Tabela | Descrição | Campos Principais |
|---|----------|--------|-----------|-------------------|
| 24 | **ConsumptionCache** | `consumption_cache` | Tabela de performance para motor preditivo | `id`, `tenant_id`, `product_id`, `avg_weekly_consumption`, `avg_monthly_consumption`, `trend` (Crescente/Decrescente/Estável), `last_calculated_at` |

---

### 4.3 Relacionamentos Chave

```php
// Tenant tem muitos Users
Tenant::hasMany(User::class);

// User tem muitas Movimentações
User::hasMany(Movement::class);

// Product tem muitos Lots e Movements
Product::hasMany(Lot::class);
Product::hasMany(Movement::class);

// Invoice tem muitos InvoiceItems e Lots
Invoice::hasMany(InvoiceItem::class);
Invoice::hasMany(Lot::class);

// BOM tem muitos BOMItems
BillOfMaterials::hasMany(BOMItem::class);
BOMItem::belongsTo(Product::class);

// PurchasePlan tem muitos PurchasePlanItems
PurchasePlan::hasMany(PurchasePlanItem::class);
```

---

## 5. Arquitetura SaaS Multi-Tenant

### 5.1 Estratégia de Isolamento

O Inogest-One utiliza o pacote **stancl/tenancy** com a estratégia de **Schema por Tenant** no PostgreSQL.

```
┌─────────────────────────────────────────────────────────────┐
│                    PostgreSQL Database                      │
│                                                             │
│  ┌─────────────────┐  ┌─────────────────┐                  │
│  │  Schema: public │  │  Schema: tenant_1 │                  │
│  │  (Central)      │  │  (Empresa A)     │                  │
│  │                 │  │                  │                  │
│  │  - tenants      │  │  - users         │                  │
│  │  - domains      │  │  - products      │                  │
│  │  - settings     │  │  - movements     │                  │
│  │                 │  │  - invoices      │                  │
│  └─────────────────┘  └─────────────────┘                  │
│                                                             │
│  ┌─────────────────┐  ┌─────────────────┐                  │
│  │  Schema: tenant_2 │  │  Schema: tenant_N │                  │
│  │  (Empresa B)    │  │  (Empresa N)     │                  │
│  │                  │  │                  │                  │
│  │  - users         │  │  - users         │                  │
│  │  - products      │  │  - products      │                  │
│  │  - movements     │  │  - movements     │                  │
│  └─────────────────┘  └─────────────────┘                  │
└─────────────────────────────────────────────────────────────┘
```

### 5.2 Fluxo de Requisição Multi-Tenant

```
1. Request → https://empresa-a.inogest-one.com
                    │
2. Middleware "IdentifyTenant" → Busca tenant pelo subdomínio
                    │
3. Tenancy::initialize($tenant) → Switch para schema da empresa
                    │
4. Controller executa query → Todos os dados vêm do schema correto
                    │
5. Response → Dados isolados por tenant
```

### 5.3 Middleware de Licenciamento e Bloqueio

```php
// app/Http/Middleware/CheckSubscription.php

public function handle(Request $request, Closure $next): Response
{
    $tenant = tenancy()->tenant;
    
    // Verifica se assinatura está vencida
    if ($tenant->subscription_expires_at < now()) {
        // Permite apenas leitura (GET)
        if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
            return response()->json([
                'error' => 'Assinatura vencida. Contate o suporte.',
                'expires_at' => $tenant->subscription_expires_at->toIso8601String()
            ], 403);
        }
    }
    
    // Verifica quota de relatórios
    $monthlyReports = ReportLog::where('tenant_id', $tenant->id)
        ->whereMonth('created_at', now()->month)
        ->count();
    
    $planLimits = [
        'base' => 20,
        'medio' => 30,
        'master' => 50,
    ];
    
    $limit = $planLimits[$tenant->plan] ?? 20;
    
    if ($monthlyReports >= $limit && $request->routeIs('reports.*')) {
        return response()->json([
            'error' => 'Quota de relatórios excedida.',
            'used' => $monthlyReports,
            'limit' => $limit
        ], 403);
    }
    
    return $next($request);
}
```

### 5.4 Paywall Dinâmico (Blade)

**Componente Blade para verificação de assinatura:**

```blade
{{-- resources/views/components/subscription-warning.blade.php --}}
@php
    $tenant = tenant();
    $daysUntilExpiry = $tenant->subscription_expires_at?->diffInDays(now(), false) ?? 999;
    $isExpired = $daysUntilExpiry < 0;
    $isExpiringSoon = $daysUntilExpiry >= 0 && $daysUntilExpiry <= 7;
@endphp

@if($isExpired)
    <div class="bg-red-50 border-2 border-red-300 rounded-xl p-6 mb-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h3 class="text-lg font-bold text-red-800">Assinatura Vencida</h3>
                <p class="text-red-600 mt-1">Sua assinatura venceu em {{ $tenant->subscription_expires_at->format('d/m/Y') }}.</p>
                <p class="text-red-600 text-sm mt-2">Entre em contato com o suporte para renovar.</p>
            </div>
        </div>
    </div>
@elseif($isExpiringSoon)
    <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-6 mb-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <h3 class="text-lg font-bold text-yellow-800">Assinatura Expirando em Breve</h3>
                <p class="text-yellow-700 mt-1">Sua assinatura expira em <strong>{{ $daysUntilExpiry }} dias</strong>.</p>
                <p class="text-yellow-600 text-sm mt-2">Renove agora para evitar interrupções.</p>
            </div>
        </div>
    </div>
@endif
```

**Middleware de verificação de quota:**

```php
// app/Http/Middleware/CheckReportQuota.php

public function handle(Request $request, Closure $next): Response
{
    $tenant = tenant();
    
    $monthlyReports = ReportLog::where('tenant_id', $tenant->id)
        ->whereMonth('created_at', now()->month)
        ->count();

    $planLimits = [
        'base' => 20,
        'medio' => 30,
        'master' => 50,
    ];

    $limit = $planLimits[$tenant->plan] ?? 20;

    if ($monthlyReports >= $limit && $request->routeIs('reports.*')) {
        return redirect()->route('dashboard')
            ->with('error', "Quota de relatórios excedida. Limite: {$limit}/mês. Usado: {$monthlyReports}.");
    }

    return $next($request);
}
```

---

## 6. Módulos Funcionais

### 6.1 Módulo de Registro por Lote (Master-Detail)

**Objetivo:** Registrar entradas de faturas com transação atômica.

```php
// app/Services/InvoiceService.php

class InvoiceService
{
    public function createInvoice(array $data): Invoice
    {
        return DB::transaction(function () use ($data) {
            // 1. Cria cabeçalho da fatura
            $invoice = Invoice::create([
                'tenant_id' => tenant()->id,
                'supplier_name' => $data['supplier_name'],
                'document_number' => $data['document_number'],
                'issue_date' => $data['issue_date'],
                'total_amount' => $data['total_amount'],
                'created_by' => auth()->id(),
            ]);
            
            // 2. Cria itens da fatura
            $invoice->items()->createMany(
                collect($data['items'])->map(fn($item) => [
                    'tenant_id' => tenant()->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ])->toArray()
            );
            
            // 3. Cria lotes para cada item
            foreach ($data['items'] as $item) {
                Lot::create([
                    'tenant_id' => tenant()->id,
                    'invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'internal_code' => 'LOTE-' . now()->format('Ymd') . '-' . Str::random(6),
                    'initial_quantity' => $item['quantity'],
                    'current_quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_price'],
                    'expiration_date' => $item['expiration_date'] ?? null,
                ]);
                
                // 4. Registra movimentação de entrada
                Movement::create([
                    'tenant_id' => tenant()->id,
                    'product_id' => $item['product_id'],
                    'type' => 'in',
                    'quantity' => $item['quantity'],
                    'balance_after' => Product::find($item['product_id'])->stock,
                    'reference' => "Fatura: {$data['document_number']}",
                    'user_id' => auth()->id(),
                ]);
            }
            
            return $invoice->fresh();
        });
    }
}
```

---

### 6.2 Módulo de Saída de Estoque (FIFO)

**Objetivo:** Baixar lotes mais antigos primeiro (First-In-First-Out).

```php
// app/Services/StockOutService.php

class StockOutService
{
    public function processStockOut(int $productId, float $quantity, string $reference): Collection
    {
        return DB::transaction(function () use ($productId, $quantity, $reference) {
            $product = Product::findOrFail($productId);
            $movements = collect();
            
            // Busca lotes disponíveis ordenados por validade (FIFO)
            $lots = $product->lots()
                ->where('current_quantity', '>', 0)
                ->orderBy('expiration_date', 'asc')
                ->get();
            
            $remainingQuantity = $quantity;
            
            foreach ($lots as $lot) {
                if ($remainingQuantity <= 0) break;
                
                $toDeduct = min($lot->current_quantity, $remainingQuantity);
                
                // Atualiza quantidade do lote
                $lot->decrement('current_quantity', $toDeduct);
                
                // Registra movimentação de saída
                $movement = Movement::create([
                    'tenant_id' => tenant()->id,
                    'product_id' => $productId,
                    'lot_id' => $lot->id,
                    'type' => 'out',
                    'quantity' => $toDeduct,
                    'balance_after' => $product->stock,
                    'reference' => $reference,
                    'user_id' => auth()->id(),
                ]);
                
                $movements->push($movement);
                $remainingQuantity -= $toDeduct;
            }
            
            if ($remainingQuantity > 0) {
                throw new \Exception("Estoque insuficiente. Faltam {$remainingQuantity} {$product->unit}");
            }
            
            return $movements;
        });
    }
}
```

---

### 6.3 Módulo de Consumo Médio Projetado

**Objetivo:** Calcular demanda semanal e alertar risco de ruptura.

```php
// app/Services/ConsumptionPredictionService.php

class ConsumptionPredictionService
{
    public function calculateAverageConsumption(Product $product, int $weeks = 4): ConsumptionCache
    {
        $startDate = now()->subWeeks($weeks);
        
        // Soma todas as saídas do produto nas últimas semanas
        $totalConsumption = Movement::where('product_id', $product->id)
            ->where('type', 'out')
            ->where('created_at', '>=', $startDate)
            ->sum('quantity');
        
        $avgWeeklyConsumption = $totalConsumption / $weeks;
        $avgMonthlyConsumption = $avgWeeklyConsumption * 4;
        
        // Calcula tendência (comparando últimas 2 semanas com as anteriores)
        $recentConsumption = Movement::where('product_id', $product->id)
            ->where('type', 'out')
            ->where('created_at', '>=', now()->subWeeks(2))
            ->sum('quantity') / 2;
        
        $previousConsumption = Movement::where('product_id', $product->id)
            ->where('type', 'out')
            ->whereBetween('created_at', [now()->subWeeks(4), now()->subWeeks(2)])
            ->sum('quantity') / 2;
        
        $trend = 'estavel';
        if ($recentConsumption > $previousConsumption * 1.1) {
            $trend = 'crescente';
        } elseif ($recentConsumption < $previousConsumption * 0.9) {
            $trend = 'decrescente';
        }
        
        // Atualiza ou cria cache
        return ConsumptionCache::updateOrCreate(
            ['tenant_id' => tenant()->id, 'product_id' => $product->id],
            [
                'avg_weekly_consumption' => round($avgWeeklyConsumption, 2),
                'avg_monthly_consumption' => round($avgMonthlyConsumption, 2),
                'trend' => $trend,
                'last_calculated_at' => now(),
            ]
        );
    }
    
    public function checkStockRisk(Product $product): array
    {
        $cache = ConsumptionCache::where('product_id', $product->id)->first();
        
        if (!$cache) {
            $this->calculateAverageConsumption($product);
            $cache = $product->consumptionCache;
        }
        
        $currentStock = $product->stock;
        $weeklyConsumption = $cache->avg_weekly_consumption;
        
        $weeksUntilRupture = $weeklyConsumption > 0 
            ? $currentStock / $weeklyConsumption 
            : PHP_INT_MAX;
        
        $riskLevel = 'baixo';
        if ($weeksUntilRupture < 1) {
            $riskLevel = 'critico';
        } elseif ($weeksUntilRupture < 2) {
            $riskLevel = 'alto';
        } elseif ($weeksUntilRupture < 4) {
            $riskLevel = 'medio';
        }
        
        return [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'current_stock' => $currentStock,
            'avg_weekly_consumption' => $weeklyConsumption,
            'weeks_until_rupture' => round($weeksUntilRupture, 1),
            'risk_level' => $riskLevel,
            'should_order' => $weeksUntilRupture < 3,
        ];
    }
}
```

---

### 6.4 Módulo de OCR de Faturas

**Objetivo:** Extrair dados de faturas automaticamente via Tesseract OCR.

```php
// app/Services/OcrInvoiceService.php

use ThijsVanderheijden\TesseractOCR;

class OcrInvoiceService
{
    public function extractFromImage(string $imagePath): array
    {
        // Usa Tesseract OCR localmente
        $ocrText = (new TesseractOCR($imagePath))
            ->run();
        
        // Extrai padrões via regex
        $patterns = [
            'document_number' => '/(?:Fatura|Fatura n.º|N.º)\s*[:.]?\s*([A-Z0-9\-]+)/i',
            'nif' => '/NIF\s*[:.]?\s*(\d{9})/i',
            'date' => '/(?:Data|Emissão)\s*[:.]?\s*(\d{2}[-\/]\d{2}[-\/]\d{4})/i',
            'total' => '/Total\s*(?:Bruto|Líquido)?\s*[:.]?\s*([\d,.]+)/i',
        ];
        
        $extracted = [];
        foreach ($patterns as $field => $pattern) {
            if (preg_match($pattern, $ocrText, $matches)) {
                $extracted[$field] = trim($matches[1]);
            }
        }
        
        // Extrai itens (padrão simplificado)
        $extracted['items'] = $this->extractItems($ocrText);
        
        return $extracted;
    }
    
    private function extractItems(string $text): array
    {
        // Implementação específica para formato de faturas angolanas
        // Pode ser aprimorada com IA (Groq/Ollama) para melhor precisão
        return [];
    }
}
```

---

### 6.5 Módulo de Sugestão de Compra via IA

**Objetivo:** Gerar planos de compra automáticos baseados em estoque e consumo.

```php
// app/Services/AiPurchaseSuggestionService.php

class AiPurchaseSuggestionService
{
    public function generatePurchasePlan(): array
    {
        $products = Product::where('is_active', true)->get();
        $suggestions = [];
        
        foreach ($products as $product) {
            $riskAnalysis = app(ConsumptionPredictionService::class)->checkStockRisk($product);
            
            if ($riskAnalysis['should_order']) {
                $suggestions[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'current_stock' => $riskAnalysis['current_stock'],
                    'avg_weekly_consumption' => $riskAnalysis['avg_weekly_consumption'],
                    'suggested_quantity' => $riskAnalysis['avg_weekly_consumption'] * 4, // 4 semanas
                    'urgency' => $riskAnalysis['risk_level'],
                    'estimated_cost' => $this->getEstimatedCost($product),
                ];
            }
        }
        
        // Ordena por urgência
        $urgencyOrder = ['critico' => 1, 'alto' => 2, 'medio' => 3, 'baixo' => 4];
        usort($suggestions, fn($a, $b) => 
            $urgencyOrder[$a['urgency']] - $urgencyOrder[$b['urgency']]
        );
        
        return $suggestions;
    }
    
    public function generateWithAI(): string
    {
        // Usa Ollama (Llama 3 local) ou Groq API para análise avançada
        $suggestions = $this->generatePurchasePlan();
        
        $prompt = "Analise estas sugestões de compra e priorize com base em:
        1. Risco de ruptura
        2. Sazonalidade (considerar mês atual)
        3. Custo-benefício
        
        Sugestões: " . json_encode($suggestions);
        
        // Chama API da Groq (free-tier) ou Ollama local
        $response = Http::post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama3-70b-8192',
            'messages' => [['role' => 'user', 'content' => $prompt]],
        ])->json();
        
        return $response['choices'][0]['message']['content'];
    }
}
```

---

## 6.5 Módulo de Exportação de Dados (CSV, Excel, PDF)

**Objetivo:** Permitir exportação de relatórios e dados em múltiplos formatos.

### 6.5.1 Exportação CSV (Nativo)

```php
// app/Http/Controllers/ProductController.php

public function exportCsv()
{
    $products = Product::with('lots')->get();
    
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="produtos_' . now()->format('Y-m-d') . '.csv"',
    ];
    
    $callback = function() use ($products) {
        $file = fopen('php://output', 'w');
        
        // Cabeçalho
        fputcsv($file, [
            'ID',
            'Nome',
            'Código de Barras',
            'Unidade',
            'Stock Atual',
            'Stock Mínimo',
            'Status'
        ]);
        
        // Dados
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

### 6.5.2 Exportação Excel (Maatwebsite/Laravel-Excel)

**Instalação:**
```bash
composer require maatwebsite/excel
```

**Classe de Export:**
```php
// app/Exports/ProductsExport.php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $products;
    
    public function __construct($products = null)
    {
        $this->products = $products ?? Product::with('lots')->get();
    }
    
    public function collection()
    {
        return $this->products;
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'Nome',
            'Código de Barras',
            'Categoria',
            'Unidade',
            'Stock Atual',
            'Stock Mínimo',
            'Valor Unitário (AKZ)',
            'Valor Total (AKZ)',
            'Status'
        ];
    }
    
    public function map($product): array
    {
        return [
            $product->id,
            $product->name,
            $product->barcode,
            $product->category ?? 'N/A',
            $product->unit,
            $product->stock,
            $product->min_stock,
            number_format($product->unit_price ?? 0, 2),
            number_format($product->total_price ?? 0, 2),
            $product->is_active ? 'Ativo' : 'Inativo'
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
```

**Controller:**
```php
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

public function exportExcel()
{
    return Excel::download(new ProductsExport, 'produtos_' . now()->format('Y-m-d') . '.xlsx');
}
```

### 6.5.3 Exportação PDF (DomPDF)

**Instalação:**
```bash
composer require barryvdh/laravel-dompdf
```

**View Blade para PDF:**
```blade
{{-- resources/views/products/pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Produtos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #3b82f6; color: white; }
        tr:nth-child(even) { background-color: #f1f5f9; }
        .header-info { margin-bottom: 20px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header-info">
        <h1>Relatório de Produtos</h1>
        <p><strong>Empresa:</strong> {{ tenant()->name }}</p>
        <p><strong>Data de Emissão:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Total de Produtos:</strong> {{ $products->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Código</th>
                <th>Unidade</th>
                <th>Stock</th>
                <th>Mínimo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->barcode ?? 'N/A' }}</td>
                <td>{{ $product->unit }}</td>
                <td>{{ number_format($product->stock, 2) }}</td>
                <td>{{ $product->min_stock }}</td>
                <td>{{ $product->is_active ? 'Ativo' : 'Inativo' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Gerado por Inogest-One em {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
```

**Controller:**
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPdf()
{
    $products = Product::with('lots')->get();
    
    $pdf = Pdf::loadView('products.pdf', compact('products'));
    
    return $pdf->download('produtos_' . now()->format('Y-m-d') . '.pdf');
}
```

### 6.5.4 View de Exportação Unificada

```blade
{{-- resources/views/products/export.blade.php --}}
<x-layout.app>
    <x-slot name="header">Exportação de Dados</x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Exportar Produtos</h2>
            
            <p class="text-slate-600 mb-6">
                Selecione o formato desejado para exportar os dados de produtos:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- CSV --}}
                <a href="{{ route('products.export.csv') }}" 
                   class="flex flex-col items-center p-6 border-2 border-slate-200 rounded-xl hover:border-green-500 hover:bg-green-50 transition-all">
                    <svg class="w-12 h-12 text-green-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="font-semibold text-slate-700">CSV</span>
                    <span class="text-xs text-slate-500 mt-1">Planilha simples</span>
                </a>

                {{-- Excel --}}
                <a href="{{ route('products.export.excel') }}" 
                   class="flex flex-col items-center p-6 border-2 border-slate-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all">
                    <svg class="w-12 h-12 text-blue-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="font-semibold text-slate-700">Excel</span>
                    <span class="text-xs text-slate-500 mt-1">Planilha completa</span>
                </a>

                {{-- PDF --}}
                <a href="{{ route('products.export.pdf') }}" 
                   class="flex flex-col items-center p-6 border-2 border-slate-200 rounded-xl hover:border-red-500 hover:bg-red-50 transition-all">
                    <svg class="w-12 h-12 text-red-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-semibold text-slate-700">PDF</span>
                    <span class="text-xs text-slate-500 mt-1">Relatório formal</span>
                </a>
            </div>

            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <p class="text-sm text-blue-800">
                    <strong>Nota:</strong> A exportação inclui todos os produtos cadastrados pela sua empresa, 
                    com informações de stock atual, histórico e lotes vinculados.
                </p>
            </div>
        </div>
    </div>
</x-layout.app>
```

---

## 7. Inteligência Industrial e Automação

### 7.1 Arquitetura do Motor Preditivo

```
┌─────────────────────────────────────────────────────────────┐
│                    Motor de Inteligência                    │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────────┐      ┌──────────────┐                    │
│  │  Histórico   │─────▶│  Cálculo de  │                    │
│  │  (Movements) │      │  Média Móvel │                    │
│  └──────────────┘      └──────┬───────┘                    │
│                               │                              │
│                               ▼                              │
│                       ┌──────────────┐                      │
│                       │  Fórmula:    │                      │
│                       │              │                      │
│                       │    Σ Qi      │                      │
│                       │ Cm = ─────   │                      │
│                       │     Wn       │                      │
│                       └──────┬───────┘                      │
│                               │                              │
│                               ▼                              │
│  ┌──────────────┐      ┌──────────────┐                    │
│  │  Alertas de  │◀─────│  Comparação  │                    │
│  │  Ruptura     │      │  Estoque     │                    │
│  └──────────────┘      └──────────────┘                    │
│                                                             │
│  ┌──────────────┐      ┌──────────────┐                    │
│  │  IA (Ollama/ │◀─────│  Geração de  │                    │
│  │  Groq)       │      │  Plano       │                    │
│  └──────────────┘      └──────────────┘                    │
└─────────────────────────────────────────────────────────────┘
```

### 7.2 Fórmula de Consumo Médio

```
                n
                Σ Qi
    Cm = ─────────────
                Wn

Onde:
    Cm = Consumo Médio Semanal
    Qi = Quantidade de saída no período i
    Wn = Número de semanas consideradas
```

### 7.3 Job Assíncrono de Cálculo (Fila)

```php
// app/Jobs/CalculateConsumptionCache.php

class CalculateConsumptionCache implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public function handle(): void
    {
        $products = Product::where('is_active', true)->lockForUpdate()->get();
        
        foreach ($products as $product) {
            app(ConsumptionPredictionService::class)->calculateAverageConsumption($product);
        }
        
        // Notifica usuários sobre produtos em risco
        $this->notifyCriticalStock();
    }
    
    private function notifyCriticalStock(): void
    {
        $criticalProducts = Product::where('is_active', true)
            ->get()
            ->filter(fn($p) => $p->needs_restock);
        
        if ($criticalProducts->isNotEmpty()) {
            Notification::send(
                User::where('role', 'admin')->get(),
                new CriticalStockAlert($criticalProducts)
            );
        }
    }
}
```

---

## 8. Segurança e Controle de Acesso

### 8.1 Matriz de Permissões por Perfil

| Permissão | Admin | Gestor | Utilizador | Visualizador |
|-----------|-------|--------|------------|--------------|
| Criar Usuários | ✅ | ❌ | ❌ | ❌ |
| Editar Configurações | ✅ | ❌ | ❌ | ❌ |
| Registrar Entrada | ✅ | ✅ | ✅ | ❌ |
| Registrar Saída | ✅ | ✅ | ✅ | ❌ |
| Registrar Perda | ✅ | ✅ | ✅ | ❌ |
| Aprovar Compras | ✅ | ✅ | ❌ | ❌ |
| Ver Relatórios | ✅ | ✅ | ✅ | ✅ |
| Exportar Relatórios | ✅ | ✅ | ❌ | ❌ |
| Auditoria de Produção | ✅ | ✅ | ✅ | ❌ |

### 8.2 Middleware de Permissões

```php
// app/Http/Middleware/CheckPermission.php

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = auth()->user();
        
        if (!$user->profile->hasPermission($permission)) {
            abort(403, 'Sem permissão para esta ação.');
        }
        
        return $next($request);
    }
}

// Uso em rotas
Route::middleware(['auth', 'permission:create-invoice'])->group(function () {
    Route::post('/invoices', [InvoiceController::class, 'store']);
});
```

### 8.3 Auditoria e Logs

Todas as operações críticas são registradas na tabela `activity_logs`:

```php
// app/Traits/Auditable.php

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn($model) => $model->logActivity('created'));
        static::updated(fn($model) => $model->logActivity('updated'));
        static::deleted(fn($model) => $model->logActivity('deleted'));
    }
    
    public function logActivity(string $action): void
    {
        ActivityLog::create([
            'tenant_id' => tenant()->id,
            'user_id' => auth()->id(),
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'action' => $action,
            'old_values' => $action === 'updated' ? $this->getOriginal() : null,
            'new_values' => $action !== 'deleted' ? $this->getAttributes() : null,
        ]);
    }
}
```

---

## 9. Plano de Implementação

### Fase 1: Fundação (Semanas 1-2)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **1.1** | Configurar Docker Compose com PostgreSQL e Redis | ⏳ Pendente |
| **1.2** | Instalar e configurar stancl/tenancy | ⏳ Pendente |
| **1.3** | Criar migrations das 23 entidades | 🔄 Em progresso |
| **1.4** | Implementar Models com relacionamentos | 🔄 Em progresso (5/23) |
| **1.5** | Configurar Laravel Sanctum para autenticação API | ⏳ Pendente |

---

### Fase 2: Core de Estoque (Semanas 3-5)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **2.1** | CRUD de Products e Suppliers | ⏳ Pendente |
| **2.2** | Serviço de entrada de faturas (InvoiceService) | ⏳ Pendente |
| **2.3** | Serviço de saída de estoque (StockOutService) | ⏳ Pendente |
| **2.4** | Registro de perdas (Loss) | ⏳ Pendente |
| **2.5** | Requisições internas | ⏳ Pendente |
| **2.6** | Frontend React - Dashboard de estoque | ⏳ Pendente |

---

### Fase 3: Produção e BOM (Semanas 6-8)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **3.1** | CRUD de BillOfMaterials e BOMItems | ⏳ Pendente |
| **3.2** | Auditoria de produção | ⏳ Pendente |
| **3.3** | Inventário de turno (ShiftInventory) | ⏳ Pendente |
| **3.4** | Mapa de vendas diárias | ⏳ Pendente |
| **3.5** | Frontend React - Fichas técnicas | ⏳ Pendente |

---

### Fase 4: Financeiro e Compras (Semanas 9-10)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **4.1** | Controle de saldos (Balance, CashBox) | ⏳ Pendente |
| **4.2** | Planos de compra (PurchasePlan) | ⏳ Pendente |
| **4.3** | Histórico de fornecedores | ⏳ Pendente |
| **4.4** | Frontend React - Financeiro | ⏳ Pendente |

---

### Fase 5: Inteligência e Automação (Semanas 11-13)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **5.1** | Motor de consumo médio (ConsumptionPredictionService) | ⏳ Pendente |
| **5.2** | OCR de faturas com Tesseract | ⏳ Pendente |
| **5.3** | Integração com Groq/Ollama para IA | ⏳ Pendente |
| **5.4** | Jobs assíncronos de cálculo | ⏳ Pendente |
| **5.5** | Alertas de ruptura | ⏳ Pendente |

---

### Fase 6: SaaS e Licenciamento (Semanas 14-15)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **6.1** | Middleware de verificação de assinatura | ⏳ Pendente |
| **6.2** | Paywall dinâmico no frontend | ⏳ Pendente |
| **6.3** | Quota de relatórios por plano | ⏳ Pendente |
| **6.4** | Sistema de faturamento SaaS | ⏳ Pendente |

---

### Fase 7: Relatórios e Exportação (Semanas 16-17)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **7.1** | Relatórios PDF com Spatie Browsershot | ⏳ Pendente |
| **7.2** | Exportação Excel com Laravel Excel | ⏳ Pendente |
| **7.3** | Dashboard analítico | ⏳ Pendente |
| **7.4** | Emails automatizados (Mailtrap) | ⏳ Pendente |

---

### Fase 8: Testes e Deploy (Semanas 18-20)

| Tarefa | Descrição | Status |
|--------|-----------|--------|
| **8.1** | Testes unitários (PHPUnit) | ⏳ Pendente |
| **8.2** | Testes de integração (API) | ⏳ Pendente |
| **8.3** | Testes E2E (Playwright/Cypress) | ⏳ Pendente |
| **8.4** | Configuração de produção | ⏳ Pendente |
| **8.5** | CI/CD pipeline | ⏳ Pendente |

---

## 📊 Resumo do Progresso Atual

| Componente | Implementado | Pendente | Progresso |
|------------|--------------|----------|-----------|
| **Docker Compose** | ✅ MySQL, Redis, Worker, Scheduler, Vite | - | **100%** |
| **Arquivo .env** | ✅ Configurado para MySQL + Redis | - | **100%** |
| **Documentação** | ✅ ARQUITETURA.md, INICIALIZACAO.md | - | **100%** |
| **Models** | 5 (User, Product, Invoice, Lot, Movement) | 19 | 21% |
| **Migrations** | Parcial (create_inventory_structure) | 18 tabelas | 15% |
| **Frontend** | ❌ | 100% | 0% |
| **SaaS/Tenant** | ❌ | 100% | 0% |
| **Serviços** | ❌ | 100% | 0% |
| **IA/OCR** | ❌ | 100% | 0% |

---

## 📞 Próximos Passos Imediatos

1. ✅ **Atualizar docker-compose.yml** para MySQL + Redis + Worker + Scheduler
2. ✅ **Atualizar .env** para usar Redis em cache, sessões e filas
3. ✅ **Criar documentação** de arquitetura e inicialização
4. ⏳ **Instalar stancl/tenancy** via Composer
5. ⏳ **Criar migrations restantes** para as 18 tabelas pendentes
6. ⏳ **Implementar Models** com relacionamentos completos
7. ⏳ **Configurar Laravel Sanctum** para autenticação API

---

**Documento criado em:** 30 de Março de 2026  
**Autor:** Sistema de Documentação Inogest-One  
**Confidencialidade:** Uso interno da equipe de desenvolvimento
