<x-app-layout>
    <div class="page-stack-sm">
        <div class="page-actions">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Meu perfil</h2>
                <p class="mt-0.5 text-xs text-gray-500">Gerencie seus dados de acesso ao painel.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            <section class="card">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="card">
                @include('profile.partials.update-password-form')
            </section>
        </div>

        <section class="card border-red-200">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
