<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">Confirme sua senha</h2>
        <p class="mt-1 text-sm text-gray-500">Esta é uma área segura. Confirme sua senha para continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Senha')" />

            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <x-primary-button class="w-full py-2">
            Confirmar
        </x-primary-button>
    </form>
</x-guest-layout>
