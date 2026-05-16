<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inogest-One') }}</title>

        <!-- Google Fonts: Inter & Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>

        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                            display: ['Outfit', 'sans-serif'],
                        },
                        colors: {
                            primary: {
                                50: '#f8fafc',
                                100: '#f1f5f9',
                                200: '#e2e8f0',
                                300: '#cbd5e1',
                                400: '#94a3b8',
                                500: '#64748b',
                                600: '#475569',
                                700: '#334155',
                                800: '#1e293b',
                                900: '#0f172a',
                                950: '#020617',
                            },
                            accent: {
                                DEFAULT: '#2563eb',
                                dark: '#1d4ed8',
                            }
                        }
                    }
                }
            }
        </script>
        
        <style>
            body {
                background-image: url('/images/login-bg.png');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
            .glass-card {
                background: #0f172a; /* slate-900 */
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }
            .gradient-overlay {
                background: rgba(2, 6, 23, 0.85); /* Solid dark overlay, no gradient */
            }
        </style>
    </head>
    <body class="font-sans antialiased min-h-screen relative flex items-center justify-center overflow-hidden p-4">
        
        <!-- Background Overlay -->
        <div class="absolute inset-0 gradient-overlay z-0"></div>

        <div class="relative z-10 w-full max-w-lg">
            <!-- Branding -->
            <div class="mb-10 text-center">
                {{-- <img src="{{ asset('images/logo-nexa.png') }}" alt="Logo Nexa" class="h-20 mx-auto drop-shadow-2xl transition-transform hover:scale-105 duration-300"> --}}
            </div>

            <!-- Content -->
            <div class="glass-card p-8 sm:p-12 rounded-[2.5rem] relative">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-white/40 text-xs font-medium flex flex-col items-center gap-3">
                <div class="flex items-center gap-2 px-4 py-1.5 bg-white/5 rounded-full border border-white/10 backdrop-blur-sm">
                    <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                    <span>Conexão Segura AES-256</span>
                </div>
                <p>&copy; {{ date('Y') }} Inogest Industrial Intelligence. Todos os direitos reservados.</p>
            </div>
        </div>

        <script>
            lucide.createIcons();
        </script>
    </body>
</html>
