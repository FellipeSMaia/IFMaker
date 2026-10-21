<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IFMAKER Inventário</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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

        .bg-ifg-50 { background-color: #f0faf4; }
        .bg-ifg-600 { background-color: #1a7f50; }
        .text-ifg-600 { color: #1a7f50; }
        .text-ifg-700 { color: #176643; }
        .border-ifg-100 { border-color: #d9f2e3; }
        .border-ifg-500 { border-color: #27a066; }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-white font-sans text-gray-900">
    @include('layouts.navbar')

    <main>
        {{ $slot }}
    </main>

    @include('layouts.footer')
</body>
</html>
