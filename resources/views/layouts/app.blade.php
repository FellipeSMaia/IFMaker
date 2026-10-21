<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link
            href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
            rel="stylesheet"
        >
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f5f7f6] font-sans antialiased text-gray-900">
        <div class="min-h-screen">

            @include('layouts.navigation')

            <header class="fixed left-64 right-0 top-0 z-30 flex h-14 items-center justify-between border-b border-gray-200 bg-white px-4 sm:px-5 lg:px-6">
                <div class="flex items-center gap-3">
                    <div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.18em] text-gray-400">IFMaker</p>
                        <h1 class="text-sm font-semibold text-gray-900">
                            @if (request()->routeIs('dashboard')) Dashboard
                            @elseif (request()->routeIs('inventario*')) Inventário
                            @elseif (request()->routeIs('emprestimos*')) Empréstimos
                            @elseif (request()->routeIs('eventos*')) Eventos
                            @elseif (request()->routeIs('laboratorio.manage')) Gerenciamento do laboratório
                            @elseif (request()->routeIs('monitor*')) Monitores
                            @elseif (request()->routeIs('notas*')) Notas Fiscais
                            @elseif (request()->routeIs('ifmaker-em-acao')) IFMaker em Ação
                            @else Painel de Gestão
                            @endif
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if (request()->routeIs('inventario*'))
                        @livewire('search-item')
                    @endif
                    @can('manage-monitors')
                        @livewire('loan-notifications')
                    @endcan
                </div>
            </header>

            <main class="ml-64 min-h-screen min-w-0 w-[calc(100%_-_16rem)] max-w-[calc(100vw_-_16rem)] overflow-x-hidden pt-14">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
