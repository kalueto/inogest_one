<section>
    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nome Completo</label>
            <input id="name" name="name" type="text" 
                   class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" 
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @if($errors->has('name'))
                <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->first('name') }}</p>
            @endif
        </div>

        <div>
            <label for="email" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Endereço de Email</label>
            <input id="email" name="email" type="email" 
                   class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-accent font-bold" 
                   value="{{ old('email', $user->email) }}" required autocomplete="username">
            @if($errors->has('email'))
                <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-accent hover:bg-blue-700 text-white font-black py-3 px-8 rounded-2xl shadow-lg shadow-accent/20 transition-all active:scale-95">
                Guardar Alterações
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-emerald-600 font-bold flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Actualizado com sucesso.
                </p>
            @endif
        </div>
    </form>
</section>
