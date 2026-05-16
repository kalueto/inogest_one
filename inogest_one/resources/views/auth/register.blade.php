<x-guest-layout>
    <div class="prose">
        <h2>Registo desativado</h2>
        <p>O registo público foi desativado. Para criar uma nova conta, primeiro cria uma <strong>Empresa</strong> e o seu primeiro Administrador.</p>
        <a href="{{ route('onboarding.create') }}" class="btn btn-primary">Criar Empresa e Admin</a>
        <p class="mt-4 text-sm text-gray-600">Se és um utilizador existente, <a href="{{ route('login') }}">entra aqui</a>.</p>
    </div>
</x-guest-layout>
