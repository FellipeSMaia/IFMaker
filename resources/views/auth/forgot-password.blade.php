<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">Recuperar senha</h2>
        <p class="mt-1 text-sm text-gray-500">Informe seu e-mail e enviaremos um link para você definir uma nova senha.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <x-primary-button class="w-full py-2">
            Enviar link de redefinição
        </x-primary-button>

        @if (Route::has('login'))
            <p class="text-center text-sm text-gray-500">
                <a class="font-medium text-ifg-600 hover:underline" href="{{ route('login') }}">Voltar para o login</a>
            </p>
        @endif
    </form>
</x-guest-layout>
