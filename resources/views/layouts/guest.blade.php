<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('layouts.theme-init')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-[#f5f7f6] font-sans text-gray-900 antialiased">
        <div class="absolute right-4 top-4 z-30">
            <x-theme-toggle />
        </div>

        <div class="flex min-h-screen">
            {{-- Painel da marca, no mesmo tom da sidebar do painel administrativo --}}
            <aside class="relative hidden w-[26rem] shrink-0 flex-col justify-between overflow-hidden bg-sidebar p-10 lg:flex">
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sidebar-active/60"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-sidebar-hover/50"></div>

                <a href="/" class="relative flex items-center gap-3">
                    <div class="app-brand-mark">
                        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9.75 2.25a.75.75 0 0 0-.75.75V9L4.414 14.586A2.25 2.25 0 0 0 4 16.02V18A2.25 2.25 0 0 0 6.25 20.25h11.5A2.25 2.25 0 0 0 20 18v-1.98a2.25 2.25 0 0 0-.414-1.434L15 9V3a.75.75 0 0 0-.75-.75h-4.5Zm5.625 7.894-3.375-4.5V4.5h-3v1.144l-3.375 4.5A.75.75 0 0 0 6 10.5v.75h12v-.75a.75.75 0 0 0-.375-.356l-.25-.35Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold leading-tight text-white">IFMaker</div>
                        <div class="text-xs leading-tight text-sidebar-text">Gestão de Laboratórios</div>
                    </div>
                </a>

                <div class="relative">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-sidebar-text">
                        <span class="h-1.5 w-1.5 rounded-full bg-ifg-300"></span>
                        Inventário acadêmico
                    </div>
                    <h1 class="text-2xl font-bold leading-snug tracking-tight text-white">
                        Equipamentos, empréstimos e eventos do laboratório em um só lugar.
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-sidebar-text">
                        Acompanhe o inventário, registre empréstimos e organize a agenda do IFMaker.
                    </p>
                </div>

                <p class="relative text-xs text-sidebar-text/60">© {{ date('Y') }} IFMaker · Instituto Federal de Goiás</p>
            </aside>

            <main class="flex flex-1 flex-col items-center justify-center px-4 py-10 sm:px-6">
                <a href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="app-brand-mark">
                        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9.75 2.25a.75.75 0 0 0-.75.75V9L4.414 14.586A2.25 2.25 0 0 0 4 16.02V18A2.25 2.25 0 0 0 6.25 20.25h11.5A2.25 2.25 0 0 0 20 18v-1.98a2.25 2.25 0 0 0-.414-1.434L15 9V3a.75.75 0 0 0-.75-.75h-4.5Zm5.625 7.894-3.375-4.5V4.5h-3v1.144l-3.375 4.5A.75.75 0 0 0 6 10.5v.75h12v-.75a.75.75 0 0 0-.375-.356l-.25-.35Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold leading-tight text-gray-900">IFMaker</div>
                        <div class="text-xs leading-tight text-gray-500">Gestão de Laboratórios</div>
                    </div>
                </a>

                <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
                    {{ $slot }}
                </div>

                @if (Route::has('register') && ! request()->routeIs('register'))
                    <div class="mt-5 text-center text-sm text-gray-500">
                        Não possui uma conta?
                        <a href="{{ route('register') }}" class="font-medium text-ifg-600 hover:underline">Cadastre-se</a>
                    </div>
                @endif
            </main>
        </div>
    </body>
</html>
