@props([
    'name' => null,
    'id' => null,
    'show' => false,
    'maxWidth' => '2xl',
    'type' => 'default', // 'default', 'danger', 'warning', 'success', 'info'
    'title' => null,
    'closeable' => true,
    'focusable' => true,
])

@php
$modalId = $id ?? $name ?? 'modal-' . md5($attributes->wire('model')->value() ?? uniqid());

$maxWidthClass = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-3xl',
    '4xl' => 'sm:max-w-4xl',
    'full' => 'sm:max-w-full sm:m-4',
][$maxWidth] ?? 'sm:max-w-2xl';

$typeStyles = [
    'default' => [
        'iconBg' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
    ],
    'danger' => [
        'iconBg' => 'bg-red-50 text-red-600 dark:bg-red-950/60 dark:text-red-400 border border-red-100 dark:border-red-900/40',
    ],
    'warning' => [
        'iconBg' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-100 dark:border-amber-900/40',
    ],
    'success' => [
        'iconBg' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/40',
    ],
    'info' => [
        'iconBg' => 'bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-100 dark:border-blue-900/40',
    ],
][$type] ?? [
    'iconBg' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
];

$hasCustomHeader = isset($title) || !empty($title) || isset($header);
$hasCustomFooter = isset($footer) || isset($actions);
$modalTitle = $title ?? ($header ?? null);
@endphp

<div
    x-data="{
        show: @js($show),
        closeable: @js($closeable),
        init() {
            this.$watch('show', value => {
                if (value) {
                    document.body.classList.add('overflow-hidden');
                    {{ $focusable ? 'setTimeout(() => this.firstFocusable()?.focus(), 80);' : '' }}
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            });
            if (this.show) {
                document.body.classList.add('overflow-hidden');
            }
        },
        destroy() {
            document.body.classList.remove('overflow-hidden');
        },
        open() {
            this.show = true;
        },
        close() {
            if (!this.closeable) return;
            this.show = false;
        },
        focusables() {
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])';
            return [...this.$el.querySelectorAll(selector)].filter(el => !el.hasAttribute('disabled'));
        },
        firstFocusable() { return this.focusables()[0]; },
        lastFocusable() { return this.focusables().slice(-1)[0]; },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable(); },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable(); },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1); },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1; },
    }"
    x-modelable="show"
    @if ($name)
        x-on:open-modal.window="
            if ($event.detail === '{{ $name }}' || (typeof $event.detail === 'object' && $event.detail?.name === '{{ $name }}')) {
                open();
            }
        "
        x-on:close-modal.window="
            if ($event.detail === '{{ $name }}' || (typeof $event.detail === 'object' && $event.detail?.name === '{{ $name }}')) {
                close();
            }
        "
    @endif
    x-on:close.stop="close()"
    x-on:keydown.escape.window="close()"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0 flex items-center justify-center"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $modalId }}-title"
    style="display: {{ $show ? 'flex' : 'none' }};"
    {{ $attributes->except(['class', 'name', 'id', 'show', 'maxWidth', 'type', 'title', 'closeable', 'focusable']) }}
>
    {{-- Backdrop suave e escurecido com desfoque --}}
    <div
        x-show="show"
        x-on:click="close()"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
        aria-hidden="true"
    ></div>

    {{-- Caixa/Card do Modal --}}
    <div
        x-show="show"
        x-on:click.stop
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full transform overflow-hidden rounded-2xl border border-gray-200/80 bg-[var(--surface)] text-left shadow-2xl transition-all sm:my-8 {{ $maxWidthClass }} dark:border-gray-800"
    >
        {{-- Cabeçalho Opcional com Título e Ícone --}}
        @if ($hasCustomHeader)
            <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4.5 dark:border-gray-800/80">
                <div class="flex items-center gap-3">
                    {{-- Ícone (slot customizado ou presets por type) --}}
                    @if (isset($icon))
                        {{ $icon }}
                    @elseif ($type !== 'default')
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $typeStyles['iconBg'] }}">
                            @if ($type === 'danger')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            @elseif ($type === 'warning')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @elseif ($type === 'success')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @elseif ($type === 'info')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            @endif
                        </div>
                    @endif

                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white" id="{{ $modalId }}-title">
                            {{ $modalTitle }}
                        </h3>
                    </div>
                </div>

                @if ($closeable)
                    <button
                        type="button"
                        x-on:click="close()"
                        class="app-icon-button -mr-2 text-gray-400 transition-colors hover:text-gray-600 dark:text-gray-400 dark:hover:text-gray-200"
                        aria-label="Fechar modal"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>
        @endif

        {{-- Conteúdo / Mensagem principal --}}
        <div class="{{ ($hasCustomHeader || $hasCustomFooter) ? 'px-6 py-5 text-sm text-gray-600 dark:text-gray-300' : '' }}">
            {{ $slot }}
        </div>

        {{-- Rodapé Opcional com Ações (Cancelar / Confirmar) --}}
        @if ($hasCustomFooter)
            <div class="flex flex-col-reverse gap-2 border-t border-gray-100 bg-gray-50/70 px-6 py-3.5 sm:flex-row sm:justify-end sm:gap-3 dark:border-gray-800/80 dark:bg-gray-900/40">
                {{ $footer ?? $actions }}
            </div>
        @endif
    </div>
</div>
