@php
    $usuarioAutenticado = Auth::user();
    $monitorAtivo = $usuarioAutenticado instanceof \App\Models\Monitor;
    $perfilAtivo = $monitorAtivo ? 'Monitor' : 'Administrador';
    $nomeUsuario = $monitorAtivo ? $usuarioAutenticado->nome : $usuarioAutenticado->name;
    $iniciais = collect(preg_split('/\s+/', trim(preg_replace('/^(Prof\.|Dr\.|Téc\.|Monitor)\s+/iu', '', $nomeUsuario))))
        ->filter()
        ->take(2)
        ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
        ->implode('');

    $icones = [
        'grid' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
        'box' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'arrows' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
        'calendar' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        'beaker' => 'M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5',
        'document' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        'chart' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
        'users' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'user' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        'logout' => 'M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9',
    ];

    $itensMenu = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'match' => 'dashboard', 'icon' => 'grid'],
        ['route' => 'inventario', 'label' => 'Inventário', 'match' => 'inventario*', 'icon' => 'box'],
        ['route' => 'emprestimos', 'label' => 'Empréstimos', 'match' => 'emprestimos*', 'icon' => 'arrows'],
        ['route' => 'eventos.manage', 'label' => 'Gerenciar Eventos', 'match' => 'eventos.manage', 'icon' => 'calendar'],
        ['route' => 'laboratorio.manage', 'label' => 'Gerenciar Laboratório', 'match' => 'laboratorio.manage', 'icon' => 'beaker'],
        ['route' => 'notas.index', 'label' => 'Notas Fiscais', 'match' => 'notas*', 'icon' => 'document'],
    ];

    if (\Illuminate\Support\Facades\Gate::allows('manage-monitors')) {
        $itensMenu[] = ['route' => 'relatorios.historico', 'label' => 'Relatórios', 'match' => 'relatorios.historico*', 'icon' => 'chart'];
        $itensMenu[] = ['route' => 'monitor', 'label' => 'Monitores', 'match' => 'monitor*', 'icon' => 'users'];
    }
@endphp

<aside class="app-sidebar" :class="{ 'is-open': sidebarOpen }">
    <div class="app-brand">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3">
            <div class="app-brand-mark">
                <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9.75 2.25a.75.75 0 0 0-.75.75V9L4.414 14.586A2.25 2.25 0 0 0 4 16.02V18A2.25 2.25 0 0 0 6.25 20.25h11.5A2.25 2.25 0 0 0 20 18v-1.98a2.25 2.25 0 0 0-.414-1.434L15 9V3a.75.75 0 0 0-.75-.75h-4.5Zm5.625 7.894-3.375-4.5V4.5h-3v1.144l-3.375 4.5A.75.75 0 0 0 6 10.5v.75h12v-.75a.75.75 0 0 0-.375-.356l-.25-.35Z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold leading-tight text-white">IFMaker</div>
                <div class="truncate text-xs leading-tight text-sidebar-text">Gestão de Laboratórios</div>
            </div>
        </a>
        <button type="button" class="-mr-1 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-sidebar-text transition-colors hover:bg-sidebar-hover hover:text-white lg:hidden" @click="sidebarOpen = false" aria-label="Fechar menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="app-nav" aria-label="Menu principal">
        <div class="app-nav-label">Menu Principal</div>
        @foreach ($itensMenu as $item)
            @php($ativo = request()->routeIs($item['match']))
            <a href="{{ route($item['route']) }}" @class(['app-nav-link', 'is-active' => $ativo])>
                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icones[$item['icon']] }}" />
                </svg>
                <span class="truncate">{{ $item['label'] }}</span>
                @if ($ativo)
                    <svg class="ml-auto h-3.5 w-3.5 shrink-0 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="app-profile">
        <div class="flex items-center gap-3">
            <div class="app-avatar">{{ $iniciais }}</div>
            <div class="min-w-0 flex-1">
                <div class="truncate text-xs font-medium text-white">{{ $nomeUsuario }}</div>
                <div class="truncate text-xs text-sidebar-text">{{ $perfilAtivo }}</div>
            </div>
        </div>
        <div class="mt-3 space-y-0.5">
            @if ($usuarioAutenticado instanceof \App\Models\User)
                <a href="{{ route('profile.edit') }}" @class(['app-nav-link py-2', 'is-active' => request()->routeIs('profile*')])>
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icones['user'] }}" />
                    </svg>
                    Perfil
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="app-nav-link py-2">
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icones['logout'] }}" />
                    </svg>
                    Sair
                </button>
            </form>
        </div>
    </div>
</aside>
