<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">Entrar no painel</h2>
        <p class="mt-1 text-sm text-gray-500">Acesse com seu e-mail e senha cadastrados.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Senha')" />
                @if (Route::has('password.request'))
                    <a class="mb-1.5 text-xs font-medium text-ifg-600 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Esqueceu sua senha?') }}
                    </a>
                @endif
            </div>

            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="inline-flex items-center gap-2">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-ifg-600 focus:ring-ifg-500" name="remember">
            <span class="text-sm text-gray-600">{{ __('Lembre de mim') }}</span>
        </label>

        <x-primary-button class="w-full py-2">
            {{ __('Entrar') }}
        </x-primary-button>
    </form>
</x-guest-layout>
