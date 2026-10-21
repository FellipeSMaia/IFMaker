<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal do IFMaker Uruaçu - Explore nosso acervo de ferramentas, planeje seus projetos e conecte-se com as nossas atividades.">
    <title>IFMAKER URUAÇU</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Definindo a cor verde customizada do design para uso fácil */
        :root {
            --ifmaker-green: #0a443a;
        }
        .text-ifmaker-green {
            color: var(--ifmaker-green);
        }
        .bg-ifmaker-green {
            background-color: var(--ifmaker-green);
        }
        .border-ifmaker-green {
            border-color: var(--ifmaker-green);
        }
        /* Ajuste fino para a tipografia sans-serif limpa */
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-white font-sans text-gray-900">
  
    @include('layouts.navbar')

    <div class="container mx-auto px-3 py-16">
        @yield('content')
    </div>
   
    @include('layouts.footer')
    
</body>
</html>