@php
    $usuarioAutenticado = Auth::user();
    $monitorAtivo = $usuarioAutenticado instanceof \App\Models\Monitor;
    $perfilAtivo = $monitorAtivo ? 'MONITOR' : 'ADMINISTRADOR';
    $nomeUsuario = $monitorAtivo ? $usuarioAutenticado->nome : $usuarioAutenticado->name;
@endphp

<div>
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-[#0f2e1e] shadow-xl">
        <div class="flex h-20 items-center border-b border-white/10 px-5">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3">
                <x-application-logo class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ifg-600 fill-current p-2 text-white" />
                <div class="min-w-0"><span class="block truncate text-sm font-semibold leading-tight text-white">IFMaker</span><span class="block truncate text-xs leading-tight text-[#a3c9b4]">Inventário acadêmico</span></div>
            </a>
        </div>

        <nav class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4">
            <div class="px-2 pb-2 text-[10px] font-medium uppercase tracking-[0.2em] text-[#a3c9b4]/50">Menu principal</div>
            @foreach ([
                ['route' => 'dashboard', 'label' => 'Dashboard', 'match' => 'dashboard'],
                ['route' => 'inventario', 'label' => 'Inventário', 'match' => 'inventario*'],
                ['route' => 'emprestimos', 'label' => 'Empréstimos', 'match' => 'emprestimos*'],
                ['route' => 'eventos.manage', 'label' => 'Gerenciar Eventos', 'match' => 'eventos.manage'],
                ['route' => 'laboratorio.manage', 'label' => 'Gerenciar Laboratório', 'match' => 'laboratorio.manage'],
                ['route' => 'notas.index', 'label' => 'Notas Fiscais', 'match' => 'notas*'],
            ] as $item)
                @if ($item['route'] !== 'notas' || auth()->user() instanceof \App\Models\User)
                    @php($itemRoute = $item['route'])
                    <a href="{{ route($itemRoute) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($item['match']) ? 'bg-[#1e5238] text-white' : 'text-[#a3c9b4] hover:bg-[#1a4530] hover:text-white' }}">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-current text-[10px]">{{ strtoupper(substr($item['label'], 0, 1)) }}</span>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

            @can('manage-monitors')
                <a href="{{ route('relatorios.historico') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('relatorios.historico*') ? 'bg-[#1e5238] text-white' : 'text-[#a3c9b4] hover:bg-[#1a4530] hover:text-white' }}">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-current text-[10px]">R</span>
                    Relatórios
                </a>
                <a href="{{ route('monitor') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('monitor*') ? 'bg-[#1e5238] text-white' : 'text-[#a3c9b4] hover:bg-[#1a4530] hover:text-white' }}"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-current text-[10px]">M</span>Monitores</a>
            @endcan
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="mb-3 flex items-center gap-3"><div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ifg-600 text-xs font-semibold text-white">{{ strtoupper(substr($nomeUsuario, 0, 1)) }}</div><div class="min-w-0"><p class="truncate text-xs font-medium text-white">{{ $nomeUsuario }}</p><p class="truncate text-xs text-[#a3c9b4]">{{ $perfilAtivo }}</p></div></div>
            @if (auth()->user() instanceof \App\Models\User)
                <a href="{{ route('profile.edit') }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-[#a3c9b4] transition hover:bg-white/10 hover:text-white">Perfil</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-[#a3c9b4] transition hover:bg-white/10 hover:text-white">Sair</button></form>
        </div>
    </aside>
</div>
