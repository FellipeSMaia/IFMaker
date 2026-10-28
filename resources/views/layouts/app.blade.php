<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <x-theme-init />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f5f7f6] font-sans antialiased text-gray-900">
        <div
            class="min-h-screen"
            x-data="{ sidebarOpen: false }"
            x-effect="document.body.classList.toggle('overflow-hidden', sidebarOpen)"
            @keydown.escape.window="sidebarOpen = false"
        >

            @include('layouts.navigation')

            <div
                x-show="sidebarOpen"
                x-cloak
                x-transition.opacity.duration.200ms
                class="app-sidebar-overlay"
                @click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <header class="app-topbar">
                <button type="button" class="app-menu-button" @click="sidebarOpen = true" aria-label="Abrir menu" :aria-expanded="sidebarOpen.toString()">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>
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
                <x-theme-toggle />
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

        <x-confirm-modal />
    </body>
</html>
