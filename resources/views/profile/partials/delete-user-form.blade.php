<section class="space-y-6">
    <div class="flex items-center gap-4 text-rose-600">
        <i data-lucide="alert-triangle" class="w-8 h-8"></i>
        <p class="text-sm font-bold">
            A eliminação da conta é permanente e irreversível.
        </p>
    </div>

    <button type="button" onclick="document.getElementById('confirm-user-deletion').classList.remove('hidden')"
            class="bg-rose-600 hover:bg-rose-700 text-white font-black py-3 px-8 rounded-2xl shadow-lg shadow-rose-200 transition-all active:scale-95">
        Eliminar Minha Conta
    </button>

    {{-- Modal de Confirmação --}}
    <div id="confirm-user-deletion" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
                <form method="post" action="{{ route('profile.destroy') }}" class="p-8 space-y-6">
                    @csrf
                    @method('delete')

                    <h3 class="text-xl font-black text-slate-900">Tem a certeza?</h3>
                    <p class="text-sm text-slate-500">Por favor, insira a sua palavra-passe para confirmar que deseja eliminar permanentemente a sua conta.</p>

                    <div>
                        <label for="password_deletion" class="sr-only">Palavra-passe</label>
                        <input id="password_deletion" name="password" type="password" 
                               class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 outline-none focus:border-rose-500 font-bold" 
                               placeholder="Sua Palavra-passe">
                        @if($errors->userDeletion->has('password'))
                            <p class="mt-2 text-xs text-red-500 font-bold">{{ $errors->userDeletion->first('password') }}</p>
                        @endif
                    </div>

                    <div class="flex gap-4">
                        <button type="button" onclick="document.getElementById('confirm-user-deletion').classList.add('hidden')"
                                class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-2xl transition-all">
                            Cancelar
                        </button>
                        <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-black py-3 rounded-2xl shadow-lg shadow-rose-200 transition-all">
                            Eliminar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
