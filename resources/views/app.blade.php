<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal do IFMaker Uruaçu - Explore nosso acervo de ferramentas, planeje seus projetos e conecte-se com as nossas atividades.">
    <title>IFMaker Uruaçu</title>
    <x-theme-init />
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f9f7] font-sans text-gray-900 antialiased">
    @include('layouts.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- Modal global para confirmações e alertas interativos --}}
    <x-confirm-modal />
    @livewireScripts
</body>
</html>
