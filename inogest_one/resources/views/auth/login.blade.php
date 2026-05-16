<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-2xl font-display font-semibold text-white mb-2 tracking-tight">Acesso Restrito</h2>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 bg-emerald-500/10 text-emerald-400 rounded-xl border border-emerald-500/20 text-sm" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-accent transition-colors">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </div>
                <input id="email" 
                       class="block w-full pl-11 pr-4 py-4 bg-slate-800/40 border border-slate-800 rounded-2xl text-white placeholder:text-slate-600 focus:ring-4 focus:ring-accent/10 focus:border-accent transition-all outline-none" 
                       type="email" name="email" :value="old('email')" required autofocus placeholder="email@suaempresa.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500 font-semibold" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label for="password" class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Chave de Acesso</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-bold text-accent hover:text-accent-dark transition-colors uppercase tracking-wider" href="{{ route('password.request') }}">
                        Recuperar Chave
                    </a>
                @endif
            </div>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-accent transition-colors">
                    <i data-lucide="key-round" class="w-5 h-5"></i>
                </div>
                <input id="password" 
                       class="block w-full pl-11 pr-4 py-4 bg-slate-800/40 border border-slate-800 rounded-2xl text-white placeholder:text-slate-600 focus:ring-4 focus:ring-accent/10 focus:border-accent transition-all outline-none"
                       type="password"
                       name="password"
                       required placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500 font-semibold" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between py-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center">
                    <input id="remember_me" type="checkbox" class="peer h-5 w-5 cursor-pointer appearance-none rounded-lg border-2 border-slate-800 bg-slate-800/50 transition-all checked:bg-accent checked:border-accent shadow-sm" name="remember">
                    <span class="absolute text-white opacity-0 peer-checked:opacity-100 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none transition-opacity duration-200">
                        <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                    </span>
                </div>
                <span class="ms-3 text-xs font-bold text-slate-400 group-hover:text-white transition-colors uppercase tracking-wider">Manter sessão segura</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-accent hover:bg-accent-dark text-white font-bold rounded-2xl shadow-xl shadow-accent/20 hover:shadow-accent/30 active:scale-[0.98] transition-all duration-200 uppercase tracking-widest text-sm">
                <span>Entrar no Sistema</span>
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </button>
        </div>

        @if (Route::has('register'))
            <div class="text-center pt-4">
                <p class="text-xs text-slate-500 font-medium">
                    Novo na plataforma? 
                    <a href="{{ route('register') }}" class="text-accent font-bold hover:underline underline-offset-4">Solicitar Credenciais</a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
