<x-guest-layout>
    <form method="POST" action="{{ route('onboarding.store') }}" class="space-y-4">
        @csrf

        <h2 class="text-xl font-semibold">Criar Empresa e Administrador</h2>

        <div>
            <x-input-label for="company_name" :value="__('Company name')" />
            <x-text-input id="company_name" name="company[name]" required class="block mt-1 w-full" />
            <x-input-error :messages="$errors->get('company.name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="company_slug" :value="__('Company slug')" />
            <x-text-input id="company_slug" name="company[slug]" required class="block mt-1 w-full" />
            <x-input-error :messages="$errors->get('company.slug')" class="mt-2" />
        </div>

        <hr />

        <div>
            <x-input-label for="admin_name" :value="__('Admin name')" />
            <x-text-input id="admin_name" name="admin[name]" required class="block mt-1 w-full" />
            <x-input-error :messages="$errors->get('admin.name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="admin_email" :value="__('Admin email')" />
            <x-text-input id="admin_email" name="admin[email]" type="email" required class="block mt-1 w-full" />
            <x-input-error :messages="$errors->get('admin.email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="admin_password" :value="__('Password')" />
            <x-text-input id="admin_password" name="admin[password]" type="password" required class="block mt-1 w-full" />
            <x-input-error :messages="$errors->get('admin.password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="admin_password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="admin_password_confirmation" name="admin[password_confirmation]" type="password" required class="block mt-1 w-full" />
        </div>

        <div class="flex items-center justify-end">
            <x-primary-button>{{ __('Create') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
