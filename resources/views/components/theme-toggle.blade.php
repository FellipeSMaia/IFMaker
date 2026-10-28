@props(['class' => 'app-icon-button'])

@php
    $opcoes = [
        'light' => [
            'label' => 'Claro',
            'icon' => 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z',
        ],
        'dark' => [
            'label' => 'Escuro',
            'icon' => 'M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z',
        ],
        'contrast' => [
            'label' => 'Alto contraste',
            'icon' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-18v18',
        ],
    ];
@endphp

<div
    class="theme-toggle relative"
    data-theme-toggle
    x-data="{
        open: false,
        theme: document.documentElement.getAttribute('data-theme') || 'light',
        init() {
            window.addEventListener('theme-changed', (e) => {
                this.theme = e.detail?.theme || 'light';
            });
        },
        selectTheme(val) {
            if (typeof window.aplicarTema === 'function') {
                window.aplicarTema(val);
            }
            this.theme = val;
            this.open = false;
        }
    }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
>
    <button
        type="button"
        class="{{ $class }}"
        data-theme-trigger
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-haspopup="menu"
        aria-label="Alterar tema de cores"
        title="Tema"
    >
        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $opcoes['contrast']['icon'] }}" />
            <path fill="currentColor" stroke="none" d="M12 3a9 9 0 0 1 0 18V3Z" />
        </svg>
    </button>

    <div
        class="theme-menu"
        role="menu"
        aria-label="Tema de cores"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none;"
    >
        @foreach ($opcoes as $valor => $opcao)
            <button
                type="button"
                class="theme-option"
                role="menuitemradio"
                :aria-checked="(theme === '{{ $valor }}').toString()"
                @click="selectTheme('{{ $valor }}')"
                data-theme-option="{{ $valor }}"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $opcao['icon'] }}" />
                </svg>
                {{ $opcao['label'] }}
                <svg class="theme-check" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </button>
        @endforeach
    </div>
</div>
