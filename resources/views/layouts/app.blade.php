<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f5f7f6] font-sans antialiased text-gray-900">
        <div class="min-h-screen">

            @include('layouts.navigation')

            <header class="app-topbar">
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-base font-semibold text-gray-900">
                        @if (request()->routeIs('dashboard')) Dashboard
                        @elseif (request()->routeIs('inventario*')) Inventário
                        @elseif (request()->routeIs('emprestimos*')) Empréstimos
                        @elseif (request()->routeIs('eventos*')) Eventos
                        @elseif (request()->routeIs('laboratorio.manage')) Gerenciamento do laboratório
                        @elseif (request()->routeIs('monitor*')) Monitores
                        @elseif (request()->routeIs('notas*')) Notas Fiscais
                        @elseif (request()->routeIs('relatorios*')) Relatórios
                        @elseif (request()->routeIs('profile*')) Perfil
                        @elseif (request()->routeIs('ifmaker-em-acao')) IFMaker em Ação
                        @else Painel de Gestão
                        @endif
                    </h1>
                </div>

                @if (request()->routeIs('inventario*'))
                    @livewire('search-item')
                @endif
                @can('manage-monitors')
                    @livewire('loan-notifications')
                @endcan
            </header>

            <main class="app-main">
                <div class="app-content">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
