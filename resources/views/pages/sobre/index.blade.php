@extends('app')

@section('content')
    <section class="relative isolate overflow-hidden bg-ifg-950">
        <img
            src="https://images.unsplash.com/photo-1581092333322-31d2fd38a35e?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=85&amp;w=1800"
            alt=""
            class="absolute inset-0 h-full w-full object-cover object-center opacity-40"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ifg-950 via-ifg-950/90 to-ifg-950/40"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 lg:grid-cols-[1.3fr_.7fr] lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-ifg-100 backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-ifg-300"></span>
                    Quem somos
                </div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-5xl">
                    Sobre o IFMaker Uruaçu
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75">
                    Laboratório do Programa de Extensão Meninas Cientistas do IFG Uruaçu com o objetivo de interiorização e popularização da ciência,
                    tecnologia e inovação em Goiás. Os objetivos do laboratório são: inclusão, criatividade e inovação.
                    Trata-se de uma estrutura fixa com ações móveis principalmente em comunidades quilombolas, áreas rurais e urbanas de Robótica,
                    Modelagem e Impressão 3D, Geoprocessamento, Popularização da Ciência, Literatura, Química, Construção Civil.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="https://extensao.ifg.edu.br/ifmakeruruacu/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-black/15 transition hover:bg-ifg-400">
                        Saiba Mais
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5H19.5V10.5M19 5 10 14M19.5 13.5v4.25A1.75 1.75 0 0 1 17.75 19.5H6.25A1.75 1.75 0 0 1 4.5 17.75V6.25A1.75 1.75 0 0 1 6.25 4.5h4.25" /></svg>
                    </a>
                    <a href="https://www.fomentabr.org/laboratorios/12897" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">
                        Fomenta
                    </a>
                </div>
            </div>

            <div class="hidden justify-center lg:flex">
                <img src="{{ asset('images/logo-ifmaker.png') }}" alt="Mascote IFMaker Uruaçu" class="w-full max-w-sm object-contain drop-shadow-2xl transition-transform duration-300 hover:scale-105">
            </div>
        </div>
    </section>

    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">O que nos move</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Nossos Valores</h2>
            </div>

            @php
                $valores = [
                    ['titulo' => 'Inovação', 'texto' => 'Criatividade para solucionar problemas.', 'icone' => 'M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18'],
                    ['titulo' => 'Colaboração', 'texto' => 'Um ambiente aberto para compartilhar ideias e aprender juntos.', 'icone' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
                    ['titulo' => 'Tecnologia', 'texto' => 'Acesso a ferramentas modernas de fabricação, eletrônica e prototipagem.', 'icone' => 'M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25'],
                ];
            @endphp

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($valores as $valor)
                    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ifg-50 text-ifg-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $valor['icone'] }}" /></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-bold leading-snug text-gray-950">{{ $valor['titulo'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $valor['texto'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
