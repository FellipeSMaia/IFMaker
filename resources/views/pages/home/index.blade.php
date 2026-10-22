@extends('app')

@section('content')
    <section class="relative isolate overflow-hidden bg-ifg-950">
        <img
            src="https://images.unsplash.com/photo-1581092333322-31d2fd38a35e?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=85&amp;w=1800"
            alt="Estudantes desenvolvendo um projeto colaborativo de tecnologia"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-55"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ifg-950 via-ifg-950/90 to-ifg-950/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ifg-950/80 via-transparent to-transparent"></div>

        <div class="relative mx-auto grid min-h-[600px] max-w-7xl items-center gap-12 px-5 py-20 lg:grid-cols-[1.3fr_.7fr] lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-ifg-100 backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-ifg-300"></span>
                    IFMaker Uruaçu
                </div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Laboratório IFMaker
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">
                    Bem-vindo ao portal do IFMaker Uruaçu. Explore nosso acervo de ferramentas, planeje seus projetos e conecte-se com as nossas atividades.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ url('/laboratorio') }}" class="inline-flex items-center gap-2 rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-black/15 transition hover:bg-ifg-400">
                        Nosso Laboratório
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" /></svg>
                    </a>
                    <a href="{{ url('/sobre') }}" class="rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">Saiba Mais</a>
                </div>
            </div>

            <div class="hidden justify-center lg:flex">
                <img
                    src="{{ asset('images/logo-ifmaker.png') }}"
                    alt="Logo IFMaker"
                    class="w-full max-w-sm object-contain drop-shadow-2xl transition-transform duration-300 hover:scale-105"
                />
            </div>
        </div>
        <a href="https://unsplash.com/@thisisengineering" target="_blank" rel="noreferrer" class="absolute bottom-5 right-6 text-[10px] text-white/45 transition hover:text-white/80">Foto: ThisisEngineering / Unsplash</a>
    </section>

    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">O que oferecemos</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Recursos Principais</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-500">Tudo o que você precisa para tirar suas ideias do papel no IFMaker.</p>
            </div>

            @php
                $recursos = [
                    [
                        'titulo' => 'Estoque',
                        'texto' => 'Consulte o catálogo de ferramentas, componentes e materiais disponíveis no laboratório.',
                        'href' => url('/laboratorio'),
                        'acao' => 'Ver laboratório',
                        'icone' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
                    ],
                    [
                        'titulo' => 'Serviços',
                        'texto' => 'Solicite serviços de manutenção, reparo ou suporte técnico para seus projetos e equipamentos.',
                        'href' => url('/laboratorio'),
                        'acao' => 'Ver serviços',
                        'icone' => 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z',
                    ],
                    [
                        'titulo' => 'Eventos',
                        'texto' => 'Fique por dentro do calendário de oficinas, workshops e capacitações abertas à comunidade estudantil.',
                        'href' => route('eventos.index'),
                        'acao' => 'Ver agenda',
                        'icone' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
                    ],
                ];
            @endphp

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($recursos as $recurso)
                    <a href="{{ $recurso['href'] }}" class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $recurso['icone'] }}" /></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-ifg-700">{{ $recurso['titulo'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $recurso['texto'] }}</p>
                        <span class="mt-auto pt-5 text-xs font-semibold text-ifg-700">{{ $recurso['acao'] }} →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ifg-950 py-20 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-[1fr_auto] lg:items-center lg:px-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-300">Sobre o espaço</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">IFMaker é lugar de experimentar.</h2>
                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-white/65">Um laboratório de criação aberto à comunidade acadêmica, onde diferentes áreas se encontram para desenvolver projetos, compartilhar conhecimentos e construir soluções.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('eventos.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-ifg-400">Ver próximos eventos</a>
                <a href="{{ url('/contatos') }}" class="rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Fale conosco</a>
            </div>
        </div>
    </section>
@endsection
