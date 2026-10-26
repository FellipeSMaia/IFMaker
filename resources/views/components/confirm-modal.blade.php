@props([
    'show' => false,
    'title' => 'Confirmar ação',
    'message' => 'Tem certeza que deseja continuar?',
    'confirmText' => 'Confirmar',
    'cancelText' => 'Cancelar',
    'confirmAction' => null,
    'cancelAction' => null,
])

@if ($show)
    <div
        class="fixed inset-0 z-[100] flex items-center justify-center px-4"
    >
        {{-- Fundo escuro --}}
        <div
            class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm"
            @if ($cancelAction)
                wire:click="{{ $cancelAction }}"
            @endif
        ></div>

        {{-- Modal --}}
        <div
            class="relative z-10 w-full max-w-md overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl"
        >

            {{-- Cabeçalho --}}
            <div class="border-b border-gray-100 px-5 py-4">

                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-100">
                        <svg
                            class="h-5 w-5 text-red-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">
                            {{ $title }}
                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">
                            Esta ação não poderá ser desfeita.
                        </p>
                    </div>

                </div>

            </div>


            {{-- Mensagem --}}
            <div class="px-5 py-4">

                <p class="text-sm leading-relaxed text-gray-600">
                    {{ $message }}
                </p>

            </div>


            {{-- Botões --}}
            <div class="flex justify-end gap-2 border-t border-gray-100 bg-gray-50/60 px-5 py-3">

                <button
                    type="button"
                    @if ($cancelAction)
                        wire:click="{{ $cancelAction }}"
                    @endif
                    class="secondary-button"
                >
                    {{ $cancelText }}
                </button>


                <button
                    type="button"
                    @if ($confirmAction)
                        wire:click="{{ $confirmAction }}"
                        wire:loading.attr="disabled"
                        wire:target="{{ $confirmAction }}"
                    @endif
                    class="danger-button"
                >

                    <span
                        wire:loading.remove
                        wire:target="{{ $confirmAction }}"
                    >
                        {{ $confirmText }}
                    </span>

                    <span
                        wire:loading
                        wire:target="{{ $confirmAction }}"
                    >
                        Processando...
                    </span>

                </button>

            </div>

        </div>
    </div>
@endif