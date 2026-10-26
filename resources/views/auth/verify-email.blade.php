<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">Verifique seu e-mail</h2>
        <p class="mt-1 text-sm text-gray-500">Enviamos um link de verificação para o seu e-mail. Se não recebeu, podemos enviar outro.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-4" status="Um novo link de verificação foi enviado para o e-mail informado no cadastro." />
    @endif

    <div class="flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                Reenviar e-mail de verificação
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="text-sm font-medium text-gray-500 hover:text-ifg-700">
                Sair
            </button>
        </form>
    </div>
</x-guest-layout>
