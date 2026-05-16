<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="current_password" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Palavra-passe Actual</label>
            <input id="current_password" name="current_password" type="password" 
                   class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" 
                   autocomplete="current-password">
            @if($errors->updatePassword->has('current_password'))
                <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label for="password" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nova Palavra-passe</label>
            <input id="password" name="password" type="password" 
                   class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" 
                   autocomplete="new-password">
            @if($errors->updatePassword->has('password'))
                <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Confirmar Nova Palavra-passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" 
                   class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" 
                   autocomplete="new-password">
            @if($errors->updatePassword->has('password_confirmation'))
                <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-slate-900 hover:bg-black text-white font-black py-3 px-8 rounded-2xl shadow-lg transition-all active:scale-95">
                Actualizar Senha
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-emerald-600 font-bold flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Palavra-passe alterada.
                </p>
            @endif
        </div>
    </form>
</section>
