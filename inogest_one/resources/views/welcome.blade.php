<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NexaOne BI | Inteligência Industrial</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1A1A1A',
                        accent: '#2563EB',
                        secondary: '#64748B',
                        light: '#F7F9FC',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #FFFFFF;
            color: #475569;
        }
        .soft-shadow {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02), 0 1px 2px -1px rgba(0, 0, 0, 0.02);
        }
        .section-light {
            background-color: #F7F9FC;
        }
        .nav-blur {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
        }
    </style>
</head>
<body class="font-sans antialiased selection:bg-accent/10 selection:text-accent">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 top-0 border-b border-slate-100 nav-blur">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-accent rounded-lg flex items-center justify-center shadow-lg shadow-accent/10">
                    <i data-lucide="shield-check" class="text-white w-5 h-5"></i>
                </div>
                <span class="text-lg font-bold tracking-tight text-primary">Inogest<span class="font-normal text-slate-400">-One</span></span>
            </div>

            <div class="flex items-center gap-8">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-accent transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-accent transition-colors">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-accent hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-sm">Criar Conta</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-40 pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-accent text-xs font-semibold mb-8">
                Versão 2.0 • Inteligência Industrial
            </div>
            <h1 class="text-5xl lg:text-6xl font-bold text-primary tracking-tight mb-8 max-w-4xl mx-auto leading-tight">
                Gestão industrial moderna para empresas que buscam clareza.
            </h1>
            <p class="text-xl text-secondary mb-12 max-w-2xl mx-auto leading-relaxed">
                Centralize a sua produção, stock FIFO e finanças numa plataforma minimalista, segura e desenhada para o mercado angolano.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-accent hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all">
                    Começar Gratuitamente
                </a>
                <a href="#features" class="bg-white border border-slate-200 text-slate-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-slate-50 transition-all">
                    Explorar Funcionalidades
                </a>
            </div>

            <!-- Dashboard Preview -->
            <div class="mt-20 relative">
                <div class="absolute -inset-1 bg-gradient-to-b from-slate-100 to-transparent rounded-[2rem] -z-10 opacity-50"></div>
                <div class="bg-white p-2 rounded-[1.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1200" alt="Plataforma Inogest" class="rounded-[1.2rem] opacity-90">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 section-light">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary mb-4 tracking-tight">Tudo o que a sua indústria precisa</h2>
                <p class="text-secondary max-w-xl mx-auto">Funcionalidades robustas envoltas numa interface intuitiva e sem ruído.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 hover:border-accent/20 transition-all group">
                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center mb-6 transition-colors group-hover:bg-blue-50">
                        <i data-lucide="layers" class="text-secondary w-6 h-6 group-hover:text-accent"></i>
                    </div>
                    <h3 class="text-lg font-bold text-primary mb-3">Stock Inteligente (FIFO)</h3>
                    <p class="text-sm leading-relaxed">
                        Controlo automático de lotes e validades. Evite desperdícios com o sistema de saída por ordem de chegada.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 hover:border-accent/20 transition-all group">
                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center mb-6 transition-colors group-hover:bg-blue-50">
                        <i data-lucide="eye" class="text-secondary w-6 h-6 group-hover:text-accent"></i>
                    </div>
                    <h3 class="text-lg font-bold text-primary mb-3">Visibilidade Financeira</h3>
                    <p class="text-sm leading-relaxed">
                        Acompanhe o saldo dos seus bancos e caixas em tempo real. Reconciliação simples para decisões rápidas.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 hover:border-accent/20 transition-all group">
                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center mb-6 transition-colors group-hover:bg-blue-50">
                        <i data-lucide="cpu" class="text-secondary w-6 h-6 group-hover:text-accent"></i>
                    </div>
                    <h3 class="text-lg font-bold text-primary mb-3">Automação com IA</h3>
                    <p class="text-sm leading-relaxed">
                        Digitalize faturas de fornecedores com o nosso scanner OCR e importe itens automaticamente para o inventário.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-16 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:row justify-between items-center gap-8">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-slate-100 rounded flex items-center justify-center">
                    <i data-lucide="shield-check" class="text-slate-400 w-4 h-4"></i>
                </div>
                <span class="text-sm font-semibold text-primary">NexaOne BI</span>
            </div>
            
            <p class="text-sm text-slate-400">
                &copy; {{ date('Y') }} Inogest Industrial Intelligence. Todos os direitos reservados.
            </p>

            <div class="flex gap-6">
                <a href="#" class="text-slate-400 hover:text-accent transition-colors"><i data-lucide="linkedin" class="w-5 h-5"></i></a>
                <a href="#" class="text-slate-400 hover:text-accent transition-colors"><i data-lucide="twitter" class="w-5 h-5"></i></a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
