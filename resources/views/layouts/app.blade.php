<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NexaOne BI') — Gestão Inteligente</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    colors: {
                        accent:  'var(--accent)',
                        surface: 'var(--bg-card)',
                        base:    'var(--bg-base)',
                        border:  'var(--border)',
                        fg:      'var(--fg-base)',
                        muted:   'var(--fg-muted)',
                    }
                }
            }
        }
    </script>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    {{-- Vite compiled CSS (includes our design tokens) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js & Lucide --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    @php
        // Resolução robusta da empresa para branding
        $brandCompany = $currentCompany ?? null;

        if (!$brandCompany && auth()->check()) {
            $user = auth()->user();
            $brandCompany = $user->company;
            
            if (!$brandCompany) {
                $cId = app()->bound('current_company_id') ? app('current_company_id') : session('selected_company_id');
                if ($cId) {
                    $brandCompany = \App\Models\Company::find($cId);
                } elseif ($user->role === 'super_admin') {
                    $brandCompany = \App\Models\Company::first();
                }
            }
        }
        
        $primaryColor = data_get($brandCompany, 'settings.primary_color', '#2563EB');
        $secondaryColor = data_get($brandCompany, 'settings.secondary_color', '#64748B');
        
        // Conversão Hex para RGB para sombras
        $hex = str_replace('#', '', $primaryColor);
        if(strlen($hex) == 3) {
            $r = hexdec(substr($hex,0,1).substr($hex,0,1));
            $g = hexdec(substr($hex,1,1).substr($hex,1,1));
            $b = hexdec(substr($hex,2,1).substr($hex,2,1));
        } else {
            $r = hexdec(substr($hex,0,2));
            $g = hexdec(substr($hex,2,2));
            $b = hexdec(substr($hex,4,2));
        }
        $primaryRgba = "$r,$g,$b";
    @endphp

    <style>
        /* ══════════════════════════════════════════════
           NEXAONE DESIGN TOKENS — INLINE (always loaded)
           ══════════════════════════════════════════════ */
        :root {
            --bg-base:              #F0F4F8;
            --bg-card:              #FFFFFF;
            --bg-card-hover:        #F1F5F9;
            --bg-sidebar:           #FFFFFF;
            --bg-sidebar-item-hover:#F1F5F9;
            --bg-input:             #F8FAFC;
            --bg-muted:             #F1F5F9;
            --fg-base:              #0F172A;
            --fg-muted:             #475569;
            --fg-subtle:            #94A3B8;
            --fg-placeholder:       #94A3B8;
            --fg-sidebar:           #334155;
            --fg-sidebar-muted:     #64748B;
            --text-primary:         var(--fg-base);
            --text-muted:           var(--fg-muted);
            --border:               #E2E8F0;
            --border-subtle:        #F1F5F9;
            --border-input:         #CBD5E1;
            --accent:               {{ $primaryColor }};
            --accent-hover:         {{ $primaryColor }}ee;
            --accent-subtle:        rgba({{ $primaryRgba }}, 0.1);
            --accent-fg:            #FFFFFF;
            --secondary:            {{ $secondaryColor }};
            --success:              #059669;
            --success-subtle:       #ECFDF5;
            --warning:              #D97706;
            --warning-subtle:       #FFFBEB;
            --danger:               #DC2626;
            --danger-subtle:        #FEF2F2;
            --info:                 #2563EB;
            --info-subtle:          #EFF6FF;
            --shadow-card:          0 1px 3px rgba(0,0,0,0.06),0 1px 2px rgba(0,0,0,0.04);
            --shadow-raised:        0 4px 6px rgba(0,0,0,0.07),0 2px 4px rgba(0,0,0,0.05);
            --border-card:          var(--border);
            --text-primary:         var(--fg-base);
            --text-muted:           var(--fg-muted);

            /* Standard Radii */
            --radius-card:          1.5rem;   /* 24px */
            --radius-input:         0.75rem;  /* 12px */
            --radius-button:        0.75rem;  /* 12px */
        }
        html.dark {
            --bg-base:              #0D1117;
            --bg-card:              #161B22;
            --bg-card-hover:        #1C2333;
            --bg-sidebar:           #0D1117;
            --bg-sidebar-item-hover:#1C2333;
            --bg-input:             #161B22;
            --bg-muted:             #1C2333;
            --fg-base:              #E6EDF3;
            --fg-muted:             #8B949E;
            --fg-subtle:            #6E7681;
            --fg-placeholder:       #484F58;
            --fg-sidebar:           #C9D1D9;
            --fg-sidebar-muted:     #8B949E;
            --text-primary:         var(--fg-base);
            --text-muted:           var(--fg-muted);
            --border:               #21262D;
            --border-subtle:        #161B22;
            --border-input:         #30363D;
            --accent:               {{ $primaryColor }};
            --accent-hover:         {{ $primaryColor }}dd;
            --accent-subtle:        rgba({{ $primaryRgba }}, 0.15);
            --accent-fg:            #FFFFFF;
            --secondary:            {{ $secondaryColor }};
            --success:              #10B981;
            --success-subtle:       rgba(16,185,129,0.14);
            --warning:              #F59E0B;
            --warning-subtle:       rgba(245,158,11,0.14);
            --danger:               #EF4444;
            --danger-subtle:        rgba(239,68,68,0.14);
            --info:                 #3B82F6;
            --info-subtle:          rgba(59,130,246,0.14);
            --shadow-card:          0 1px 3px rgba(0,0,0,0.4),0 1px 2px rgba(0,0,0,0.3);
            --shadow-raised:        0 4px 6px rgba(0,0,0,0.5),0 2px 4px rgba(0,0,0,0.4);
            --border-card:          var(--border);
            --text-primary:         var(--fg-base);
            --text-muted:           var(--fg-muted);
            --primary-rgba:         {{ $primaryRgba }};
        }

        /* Standardize All Radii Globally */
        .rounded-2xl, .rounded-3xl, .rounded-\[2rem\], .rounded-\[2\.5rem\] { 
            border-radius: var(--radius-card) !important; 
        }
        .rounded-xl, .rounded-lg { 
            border-radius: var(--radius-input) !important; 
        }

        /* Global resets */
        body { background-color: var(--bg-base) !important; color: var(--fg-base) !important; }

        /* Sidebar — force token via !important to override any Tailwind class */
        #nx-sidebar { background-color: var(--bg-sidebar) !important; border-color: var(--border) !important; }

        /* Legacy Tailwind class overrides for dark mode */
        html.dark .bg-white     { background-color: var(--bg-card) !important; }
        html.dark .bg-slate-50   { background-color: var(--bg-base) !important; }
        html.dark .bg-slate-100  { background-color: var(--bg-muted) !important; }
        html.dark .bg-slate-200  { background-color: #21262D !important; }
        html.dark .bg-gray-50    { background-color: var(--bg-base) !important; }
        html.dark .bg-gray-100   { background-color: var(--bg-muted) !important; }

        /* Force solid dark colors for all semi-transparent 'gray' variants */
        html.dark [class*="bg-slate-50/"], 
        html.dark [class*="bg-slate-100/"],
        html.dark [class*="bg-gray-50/"],
        html.dark [class*="bg-indigo-50/"],
        html.dark [class*="bg-blue-50/"],
        html.dark [class*="bg-white/"] { 
            background-color: var(--bg-card) !important; 
        }

        /* Force dark colors for semantic alert backgrounds */
        html.dark .bg-green-50  { background-color: var(--success-subtle) !important; }
        html.dark .bg-red-50    { background-color: var(--danger-subtle) !important; }
        html.dark .bg-yellow-50 { background-color: var(--warning-subtle) !important; }
        html.dark .bg-blue-50   { background-color: var(--info-subtle) !important; }

        /* Remove decorative gradients and blurs in dark mode */
        html.dark .bg-gradient-to-br,
        html.dark .bg-gradient-to-r,
        html.dark .bg-gradient-to-t,
        html.dark .bg-gradient-to-l,
        html.dark .blur-3xl,
        html.dark .blur-2xl,
        html.dark .opacity-60,
        html.dark .opacity-50 { 
            background-image: none !important; 
            filter: none !important;
            opacity: 1 !important;
        }
        
        /* Hide specific decorative background divs */
        html.dark div[class*="from-indigo-"],
        html.dark div[class*="from-blue-"],
        html.dark div[class*="from-slate-"] { 
            display: none !important; 
        }

        html.dark .text-slate-900 { color: var(--fg-base) !important; }
        html.dark .text-slate-800 { color: #CDD9E5 !important; }
        html.dark .text-slate-700 { color: var(--fg-muted) !important; }
        html.dark .text-slate-600 { color: #8B949E !important; }
        html.dark .text-gray-900  { color: var(--fg-base) !important; }
        html.dark .text-gray-700  { color: var(--fg-muted) !important; }

        html.dark .border-slate-100 { border-color: var(--border-subtle) !important; }
        html.dark .border-slate-200 { border-color: var(--border) !important; }
        html.dark .divide-slate-100 { border-color: var(--border) !important; }

        html.dark .hover\:bg-slate-50:hover  { background-color: var(--bg-card-hover) !important; }
        html.dark .hover\:bg-slate-100:hover { background-color: var(--bg-muted) !important; }

        html.dark input:not([type="checkbox"]):not([type="radio"]),
        html.dark textarea,
        html.dark select {
            color: var(--fg-base) !important;
            background-color: var(--bg-input) !important;
            border-color: var(--border-input) !important;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder { color: var(--fg-placeholder) !important; }

        [x-cloak] { display: none !important; }

        .sidebar-active {
            background-color: var(--accent) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(var(--primary-rgba), 0.25);
        }
        .nx-sidebar-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            transition: background-color 0.15s, color 0.15s;
            color: var(--fg-sidebar);
            font-size: 0.875rem;
            font-weight: 600;
        }
        .nx-sidebar-item:hover { background-color: var(--bg-sidebar-item-hover); }
    </style>
</head>
<body style="background-color:var(--bg-base);color:var(--fg-base);" class="font-sans antialiased overflow-x-hidden">

    <div class="flex min-h-screen" x-data="{ sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false' }" x-init="$watch('sidebarOpen', val => localStorage.setItem('sidebarOpen', val))">

        {{-- ═══ SIDEBAR ══════════════════════════════════════════════ --}}
        <aside
            id="nx-sidebar"
            :class="sidebarOpen ? 'w-72' : 'w-[72px]'"
            class="flex-shrink-0 flex flex-col sticky top-0 h-screen z-40 overflow-y-auto transition-all duration-300 border-r"
            style="background-color:var(--bg-sidebar);border-color:var(--border);">

            <div :class="sidebarOpen ? 'p-5' : 'p-3'" class="transition-all duration-300 flex-1">

                {{-- Logo Dinâmico — NexaOne --}}
                <div class="flex items-center mb-8 overflow-hidden" x-data="{ isDark: document.documentElement.classList.contains('dark') }" x-init="
                    const observer = new MutationObserver(() => {
                        isDark = document.documentElement.classList.contains('dark');
                    });
                    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
                ">
                    {{-- Logo quando encolhido --}}
                    <div x-show="!sidebarOpen" class="transition-all duration-300">
                        @if($brandCompany && $brandCompany->logo)
                            <img src="{{ asset('storage/' . $brandCompany->logo) }}" alt="{{ $brandCompany->name }}" class="w-10 h-10 rounded-xl object-cover">
                        @else
                            <img src="{{ asset('images/encolher-claro.png') }}" alt="NexaOne" class="w-10 h-10 object-contain">
                        @endif
                    </div>

                    {{-- Logo completo quando expandido --}}
                    <div x-show="sidebarOpen" x-transition.opacity class="overflow-hidden">
                        @if($brandCompany && $brandCompany->logo)
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $brandCompany->logo) }}" alt="{{ $brandCompany->name }}" class="h-10 w-auto rounded-xl object-contain">
                                <span class="font-bold text-lg truncate" style="color:var(--fg-base);">{{ $brandCompany->name }}</span>
                            </div>
                        @else
                            {{-- Modo Escuro --}}
                            <template x-if="isDark">
                                <img src="{{ asset('images/logo-nexa.png') }}" alt="NexaOne" class="h-9 w-auto object-contain">
                            </template>
                            {{-- Modo Claro --}}
                            <template x-if="!isDark">
                                <img src="{{ asset('images/logo-nexa-ligth.png') }}" alt="NexaOne" class="h-9 w-auto object-contain">
                            </template>
                        @endif
                    </div>
                </div>

                {{-- Operational Profile Header --}}
                @if(isset($currentOperationalProfile) && $currentOperationalProfile)
                    <div class="px-2 mb-6" x-show="sidebarOpen" x-transition.opacity>
                        <div class="flex items-center gap-3 p-3 rounded-2xl border" 
                             style="--profile-color: {{ $currentOperationalProfile->color }}; background-color: var(--profile-color)10; border-color: var(--profile-color)30;">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" 
                                 style="background-color: var(--profile-color); color: #fff;">
                                <i data-lucide="{{ $currentOperationalProfile->icon }}" class="w-5 h-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-sm font-bold truncate" style="color:var(--fg-base);">{{ $currentOperationalProfile->name }}</p>
                                <p class="text-[10px] uppercase tracking-wider font-bold opacity-60" style="color: var(--profile-color);">
                                    {{ auth()->user()->roleGlobal->name ?? auth()->user()->getRoleLabel() }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <nav class="space-y-0.5" x-data="{ badges: {} }" x-init="fetch('/api/menu/badges').then(r=>r.json()).then(d=>badges=d)">

                    {{-- Dynamic Profile Menus --}}
                    @if(isset($currentOperationalProfile))
                        @foreach(auth()->user()->getMenuItems() as $item)
                            <a href="{{ $item['route'] ?? '#' }}" 
                               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-150 {{ request()->is(trim($item['route'], '/')) ? 'sidebar-active' : '' }}"
                               style="color:var(--fg-sidebar);" 
                               onmouseover="this.style.backgroundColor='var(--bg-sidebar-item-hover)'" 
                               onmouseout="this.style.backgroundColor='transparent'"
                               :title="!sidebarOpen ? '{{ $item['label'] }}' : ''">
                                <i data-lucide="{{ $item['icon'] ?? 'circle' }}" class="w-4 h-4 flex-shrink-0"></i>
                                <span x-show="sidebarOpen" x-transition.opacity class="text-sm font-semibold whitespace-nowrap">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                        
                        @if(count(auth()->user()->getMenuItems()) > 0)
                            <div class="my-4 border-t border-[var(--border)] opacity-50" x-show="sidebarOpen"></div>
                        @endif
                    @endif

                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'sidebar-active' : '' }}"
                       @if(!request()->routeIs('dashboard')) style="color:var(--fg-sidebar);" onmouseover="this.style.backgroundColor='var(--bg-sidebar-item-hover)'" onmouseout="this.style.backgroundColor='transparent'" @endif
                       :title="!sidebarOpen ? 'Dashboard' : ''">
                        <i data-lucide="layout-grid" class="w-4 h-4 flex-shrink-0"></i>
                        <span x-show="sidebarOpen" x-transition.opacity class="text-sm font-semibold whitespace-nowrap">Dashboard</span>
                    </a>

                    {{-- COMPRAS --}}
                    <x-menu.section title="Compras" icon="shopping-cart" :active="request()->routeIs('invoices.*','suppliers.*','purchase-requests.*','purchase-plans.*')">
                        <x-menu.item route="{{ route('invoices.create') }}" icon="file-plus" label="Entrada por Fatura" :active="request()->routeIs('invoices.create')" />
                        <x-menu.item route="{{ route('invoices.index') }}" icon="clipboard" label="Facturas registradas" :active="request()->routeIs('invoices.index')" />
                        @if(auth()->user()->isSuperAdmin() || (auth()->user()->profile && auth()->user()->profile->role === 'gestor'))
                            <x-menu.item route="{{ route('purchase-plans.dashboard') }}" icon="calendar-check" label="Plano de Compras" :active="request()->routeIs('purchase-plans.*')" x-bind:badge="badges.purchase_plans_pending" />
                        @else
                            <x-menu.item route="{{ route('purchase-requests.index') }}" icon="calendar-check" label="Plano de Compras" :active="request()->routeIs('purchase-requests.*')" x-bind:badge="badges.purchase_requests_pending" />
                        @endif
                        <x-menu.item route="{{ route('suppliers.index') }}" icon="truck" label="Fornecedores" :active="request()->routeIs('suppliers.*')" />
                    </x-menu.section>

                    {{-- FINANÇAS --}}
                    <x-menu.section title="Finanças" icon="dollar-sign" :active="request()->routeIs('balances.*','cash-boxes.*')">
                        <x-menu.item route="{{ route('cash-boxes.index') }}" icon="wallet" label="Gestão de Caixa" :active="request()->routeIs('cash-boxes.*')" />
                        <x-menu.item route="{{ route('balances.index') }}" icon="landmark" label="Controlo de Saldos" :active="request()->routeIs('balances.*')" />
                    </x-menu.section>

                    {{-- GESTÃO DO ESTOQUE --}}
                    <x-menu.section title="Gestão do Estoque" icon="package" :active="request()->routeIs('products.*','stock.*','movements.*','internal-requests.*','loss-control.*')">
                        <x-menu.item route="{{ route('products.index') }}" icon="boxes" label="Estoque" :active="request()->routeIs('products.*')" />
                        <x-menu.item route="{{ route('stock.index') }}" icon="package-check" label="Inventário" :active="request()->routeIs('stock.*')" />
                        <x-menu.item route="{{ route('movements.index') }}" icon="history" label="Movimentos" :active="request()->routeIs('movements.*')" />
                        <x-menu.item route="{{ route('loss-control.index', ['context' => 'global']) }}" icon="trash-2" label="Controle de Perdas" :active="request()->get('context') === 'global'" />
                        <x-menu.item route="{{ route('internal-requests.index') }}" icon="file-text" label="Requisição Interna" :active="request()->routeIs('internal-requests.*')" />
                    </x-menu.section>

                    {{-- PRODUÇÃO & OPERAÇÃO --}}
                    <x-menu.section title="Produção & Operação" icon="factory" :active="request()->routeIs('production.*','bom.*','area-inventory.*','shift-inventory.*','sales-mirror.*','loss-control.*')">
                        {{-- JORNADA DE TRABALHO: Planeamento --}}
                        <x-menu.item route="{{ route('production.yields.index') }}" icon="pie-chart" label="Gestão de Rendimentos" :active="request()->routeIs('production.yields.*')" />
                        <x-menu.item route="{{ route('production.map.index') }}" icon="calendar-days" label="Mapa de Produção" :active="request()->routeIs('production.map.*')" />
                        
                        {{-- JORNADA DE TRABALHO: Execução --}}
                        <x-menu.item route="{{ route('production.dosing.index') }}" icon="scale" label="Central de Dosagem" :active="request()->routeIs('production.dosing.*')" />
                        <x-menu.item route="{{ route('bom.index') }}" icon="clipboard-list" label="Fichas Técnicas (BOM)" :active="request()->routeIs('bom.*')" />
                        
                        {{-- JORNADA DE TRABALHO: Controle --}}
                        <x-menu.item route="{{ route('area-inventory.index') }}" icon="layers" label="Estoque por Área" :active="request()->routeIs('area-inventory.*')" />
                        <x-menu.item route="{{ route('shift-inventory.index') }}" icon="clock" label="Inventário de Turno" :active="request()->routeIs('shift-inventory.*')" />
                        <x-menu.item route="{{ route('loss-control.index', ['context' => 'production']) }}" icon="trending-down" label="Controle de Perdas" :active="request()->get('context') === 'production'" />
                        <x-menu.item route="{{ route('sales-mirror.index') }}" icon="shopping-bag" label="Espelhamento de Vendas" :active="request()->routeIs('sales-mirror.*') && !request()->routeIs('sales.import')" />
                        <x-menu.item route="{{ route('sales.import') }}" icon="upload" label="Importar Vendas" :active="request()->routeIs('sales.import')" />
                        <x-menu.item route="{{ route('sales.integration') }}" icon="zap" label="Integração Operacional" :active="request()->routeIs('sales.integration')" />
                    </x-menu.section>

                    {{-- RELATÓRIOS & BI --}}
                    <x-menu.section title="Relatórios & BI" icon="file-bar-chart" :active="request()->routeIs('advanced-reports.*','data-export.*','data-import.*')">

                        <x-menu.item
                            route="{{ route('advanced-reports.index') }}"
                            icon="bar-chart-2"
                            label="Relatórios Avançados"
                            :active="request()->routeIs('advanced-reports.*')"
                            :disabled="!plan_has_module(auth()->user()->company, 'advanced_reports')"
                            :upgradeRequired="!plan_has_module(auth()->user()->company, 'advanced_reports')"
                            tooltip="Disponível no plano Platina"
                        />
                        <x-menu.item route="{{ route('data-export.index') }}" icon="download" label="Exportar Dados" :active="request()->routeIs('data-export.*')" />
                        <x-menu.item route="{{ route('data-import.index') }}" icon="upload" label="Importar Dados" :active="request()->routeIs('data-import.*')" />
                    </x-menu.section>

                    {{-- AUTOMAÇÃO & WORKFLOWS --}}
                    <x-menu.section title="Automação & Workflows" icon="zap" :active="request()->routeIs('automation.*')">
                        <x-menu.item route="{{ route('automation.index') }}" icon="layout-dashboard" label="Centro de Comando" :active="request()->routeIs('automation.index')" />
                        <x-menu.item route="{{ route('automation.workflows') }}" icon="git-branch" label="Workflows" :active="request()->routeIs('automation.workflows')" />
                        <x-menu.item route="{{ route('automation.tasks') }}" icon="check-square" label="Minhas Tarefas" :active="request()->routeIs('automation.tasks')" />
                        <x-menu.item route="{{ route('automation.approvals') }}" icon="user-check" label="Aprovações" :active="request()->routeIs('automation.approvals')" />
                    </x-menu.section>

                    {{-- SUPER ADMIN --}}
                    @if(Auth::user()->isSuperAdmin())
                    <x-menu.section title="Super Admin" icon="shield-alert" :active="request()->routeIs('admin.*')">
                        <x-menu.item route="{{ route('admin.dashboard') }}" icon="layout-dashboard" label="Admin Dashboard" :active="request()->routeIs('admin.dashboard')" />
                        <x-menu.item route="{{ route('admin.companies.index') }}" icon="building" label="Gestão de Empresas" :active="request()->routeIs('admin.companies.*')" />
                        <x-menu.item route="{{ route('admin.plans.index') }}" icon="credit-card" label="Gestão de Planos" :active="request()->routeIs('admin.plans.*')" />
                        <x-menu.item route="{{ route('admin.backups.index') }}" icon="database" label="Backup e Recuperação" :active="request()->routeIs('admin.backups.*')" />
                        <x-menu.item route="{{ route('admin.audit.index') }}" icon="file-text" label="Auditoria & Logs" :active="request()->routeIs('admin.audit.*')" />
                        <x-menu.item route="{{ route('admin.reset.index') }}" icon="database-zap" label="Reset de Dados" :active="request()->routeIs('admin.reset.*')" />
                    </x-menu.section>
                    @endif

                    {{-- CONFIGURAÇÕES --}}
                    <x-menu.section title="Configurações" icon="settings" :active="request()->routeIs('users.*', 'company.settings')">
                        <x-menu.item route="{{ route('company.settings') }}" icon="building" label="Perfil da Empresa" :active="request()->routeIs('company.settings')" />
                        <x-menu.item route="{{ route('users.index', ['tab' => 'areas']) }}" icon="map-pin" label="Cadastrar Áreas" :active="request()->get('tab') === 'areas'" />
                        <x-menu.item route="{{ route('users.index') }}" icon="users" label="Gestão de Utilizadores" :active="request()->routeIs('users.*') && request()->get('tab') !== 'areas'" />
                        <x-menu.item
                            route="{{ route('admin.backups.index') }}"
                            icon="database"
                            label="Backup e Recuperação"
                            :active="request()->routeIs('admin.backups.*')"
                            :disabled="!plan_has_module(auth()->user()->company, 'backup_recovery')"
                            :upgradeRequired="!plan_has_module(auth()->user()->company, 'backup_recovery')"
                            tooltip="Disponível no plano Platina"
                        />
                    </x-menu.section>

                </nav>
            </div>

            <div class="mt-auto p-4 border-t" style="border-color:var(--border);background-color:var(--bg-sidebar);">
                <div class="flex items-center gap-3 mb-3 px-2 overflow-hidden">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" style="background-color:var(--accent-subtle);">
                        <i data-lucide="user" class="w-4 h-4" style="color:var(--accent);"></i>
                    </div>
                    <div class="flex-1 min-w-0" x-show="sidebarOpen" x-transition.opacity>
                        <p class="text-sm font-semibold truncate" style="color:var(--fg-base);">{{ Auth::user()->name }}</p>
                        @if(strtolower(Auth::user()->name) !== strtolower(Auth::user()->getRoleLabel()))
                            <p class="text-[10px] uppercase tracking-widest" style="color:var(--fg-muted);">{{ Auth::user()->getRoleLabel() }}</p>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition-all text-sm" style="color:var(--danger);" onmouseover="this.style.backgroundColor='var(--danger-subtle)'" onmouseout="this.style.backgroundColor='transparent'" :title="!sidebarOpen ? 'Encerrar Sessão' : ''">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Encerrar Sessão</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- ═══ MAIN CONTENT ═══════════════════════════════════════ --}}
        <main class="flex-1 p-6 md:p-10 overflow-y-auto h-screen" style="background-color:var(--bg-base);">
            <header class="flex justify-between items-center mb-10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="w-10 h-10 rounded-xl flex items-center justify-center transition-all"
                        style="background-color:var(--bg-card);border:1px solid var(--border);color:var(--fg-muted);"
                        onmouseover="this.style.boxShadow='var(--shadow-raised)'" onmouseout="this.style.boxShadow=''" title="Alternar Menu">
                        <i data-lucide="menu" x-show="!sidebarOpen" class="w-4 h-4"></i>
                        <i data-lucide="x" x-show="sidebarOpen" class="w-4 h-4"></i>
                    </button>
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em]" style="color:var(--fg-subtle);">@yield('header', 'Painel de Gestão')</p>
                </div>
                <div class="flex items-center gap-4">
                    {{-- Theme Toggle --}}
                    <button id="theme-toggle" type="button"
                        class="w-10 h-10 rounded-xl flex items-center justify-center transition-all"
                        style="background-color:var(--bg-card);border:1px solid var(--border);color:var(--fg-muted);"
                        title="Alternar tema">
                        <i data-lucide="sun" id="icon-sun" class="w-4 h-4 text-yellow-500 hidden"></i>
                        <i data-lucide="moon" id="icon-moon" class="w-4 h-4 hidden"></i>
                    </button>
                    {{-- User Info --}}
                    <div class="flex items-center gap-3 pl-4 border-l" style="border-color:var(--border);">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold" style="color:var(--fg-base);">{{ Auth::user()->name }}</p>
                            @if(strtolower(Auth::user()->name) !== strtolower(Auth::user()->getRoleLabel()))
                                <p class="text-[10px] font-medium uppercase tracking-widest" style="color:var(--fg-muted);">{{ Auth::user()->getRoleLabel() }}</p>
                            @endif
                        </div>
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color:var(--accent-subtle);">
                            <i data-lucide="user" class="w-4 h-4" style="color:var(--accent);"></i>
                        </div>
                    </div>
                </div>
            </header>

            <div>
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Dark mode toggle logic
        function updateThemeIcons(isDark) {
            const sunIcon = document.getElementById('icon-sun');
            const moonIcon = document.getElementById('icon-moon');
            if (isDark) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        function setTheme(theme) {
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                updateThemeIcons(true);
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                updateThemeIcons(false);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 
                              (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            
            setTheme(savedTheme);

            document.getElementById('theme-toggle').addEventListener('click', function() {
                const isCurrentlyDark = document.documentElement.classList.contains('dark');
                setTheme(isCurrentlyDark ? 'light' : 'dark');
            });

            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
