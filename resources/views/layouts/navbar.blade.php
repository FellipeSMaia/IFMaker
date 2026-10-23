@php
    $linksPublicos = [
        ['href' => url('/'), 'label' => 'Home', 'ativo' => request()->is('/')],
        ['href' => url('/sobre'), 'label' => 'Sobre Nós', 'ativo' => request()->is('sobre')],
        ['href' => url('/laboratorio'), 'label' => 'Laboratório', 'ativo' => request()->is('laboratorio')],
        ['href' => route('eventos.index'), 'label' => 'Eventos', 'ativo' => request()->routeIs('eventos.index')],
        ['href' => url('/contatos'), 'label' => 'Contatos', 'ativo' => request()->is('contatos')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/90 backdrop-blur-xl">
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-5 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Página inicial do IFMaker">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-ifg-700 text-white shadow-sm">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true">
                    <path d="M9.75 2.25A.75.75 0 0 0 9 3v6l-4.586 5.586A2.25 2.25 0 0 0 4 16.02V18a2.25 2.25 0 0 0 2.25 2.25h11.5A2.25 2.25 0 0 0 20 18v-1.98a2.25 2.25 0 0 0-.414-1.434L15 9V3a.75.75 0 0 0-.75-.75h-4.5Z" />
                </svg>
            </span>
            <span>
                <strong class="block text-sm font-bold tracking-tight text-gray-950">IFMaker</strong>
                <span class="hidden text-[11px] font-medium uppercase tracking-[0.16em] text-ifg-700 min-[480px]:block">Instituto Federal de Goiás</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex" aria-label="Navegação principal">
            @foreach ($linksPublicos as $link)
                <a href="{{ $link['href'] }}" @class(['transition-colors hover:text-ifg-700', 'text-ifg-700' => $link['ativo']]) @if ($link['ativo']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <x-theme-toggle />
            <a href="{{ route('dashboard') }}" class="shrink-0 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:border-ifg-300 hover:text-ifg-700">
                Área administrativa
            </a>
        </div>
    </div>

    <nav class="flex gap-5 overflow-x-auto border-t border-gray-100 px-5 py-2.5 text-xs font-medium text-gray-600 md:hidden" aria-label="Navegação principal (mobile)">
        @foreach ($linksPublicos as $link)
            <a href="{{ $link['href'] }}" @class(['shrink-0 transition-colors hover:text-ifg-700', 'text-ifg-700' => $link['ativo']])>{{ $link['label'] }}</a>
        @endforeach
    </nav>
</header>
