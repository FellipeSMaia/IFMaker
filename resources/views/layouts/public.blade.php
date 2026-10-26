<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Agenda, laboratório e mural público do IFMaker Uruaçu.">
    <title>IFMaker Uruaçu</title>
    @include('layouts.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f9f7] font-sans text-gray-900 antialiased">
    @include('layouts.navbar')

    <main>
        {{ $slot }}
    </main>

    @include('layouts.footer')
</body>
</html>
