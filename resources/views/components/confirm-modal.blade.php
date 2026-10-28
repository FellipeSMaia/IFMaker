@props([
    'show' => false,
    'title' => 'Confirmar ação',
    'message' => 'Tem certeza que deseja continuar?',
    'confirmText' => 'Confirmar',
    'cancelText' => 'Cancelar',
    'confirmAction' => null,
    'cancelAction' => null,
    'type' => 'danger', // 'danger' | 'warning' | 'success' | 'info'
    'confirmButtonClass' => '',
    'isAlert' => false,
])

{{--
    Componente Global e Local de Confirmação e Alertas (Substitui confirm() e alert() nativos).
    Suporta:
    1. Acionamento global via Alpine: $dispatch('open-modal', { ... })
    2. Acionamento assíncrono via JS: await window.$confirm({ ... })
    3. Uso tradicional em Livewire com props: :show="$show" confirmAction="delete" cancelAction="cancel"
--}}
<div
    x-data="{
        show: @js($show),
        loading: false,
        title: @js($title),
        message: @js($message),
        type: @js($type),
        confirmText: @js($confirmText),
        cancelText: @js($cancelText),
        confirmButtonClass: @js($confirmButtonClass),
        isAlert: @js($isAlert),

        // Ações diretas via Blade/Livewire props
        confirmAction: @js($confirmAction),
        cancelAction: @js($cancelAction),

        // Callbacks internos e alvos dinâmicos
        _resolve: null,
        _onConfirm: null,
        _onCancel: null,
        _targetForm: null,
        _livewireComponentId: null,
        _livewireMethod: null,
        _livewireParams: [],

        init() {
            this.$watch('show', value => {
                if (value) {
                    document.body.classList.add('overflow-hidden');
                    this.$nextTick(() => {
                        const targetBtn = this.type === 'danger' && !this.isAlert
                            ? this.$refs.cancelButton
                            : this.$refs.confirmButton;
                        targetBtn?.focus();
                    });
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            });
        },

        open(detail = {}) {
            if (typeof detail === 'string') {
                detail = { message: detail };
            }

            this.type = ['danger', 'warning', 'success', 'info'].includes(detail.type) ? detail.type : 'danger';
            this.title = detail.title || (this.type === 'danger' ? 'Confirmar exclusão' : 'Confirmar ação');
            this.message = detail.message || detail.text || 'Tem certeza que deseja continuar?';
            this.confirmText = detail.confirmText || (this.type === 'danger' ? 'Excluir' : 'Confirmar');
            this.cancelText = detail.cancelText || 'Cancelar';
            this.confirmButtonClass = detail.confirmButtonClass || '';
            this.isAlert = Boolean(detail.isAlert);
            this.loading = false;

            this._resolve = detail._resolve || null;
            this._onConfirm = detail.onConfirm || null;
            this._onCancel = detail.onCancel || null;
            this._targetForm = detail.targetForm || detail.form || null;
            this._livewireComponentId = detail.livewireComponentId || detail.componentId || null;
            this._livewireMethod = detail.livewireMethod || detail.method || null;
            this._livewireParams = Array.isArray(detail.params) ? detail.params : (detail.params !== undefined ? [detail.params] : []);

            this.show = true;
        },

        close() {
            if (this.loading) return;
            this.show = false;

            if (this.cancelAction && this.$wire) {
                this.$wire.call(this.cancelAction);
            }

            if (this._resolve) {
                this._resolve(false);
                this._resolve = null;
            }

            if (typeof this._onCancel === 'function') {
                this._onCancel();
            }
        },

        async handleConfirm() {
            if (this.loading) return;

            // 1. Se veio via prop confirmAction do Livewire
            if (this.confirmAction && this.$wire) {
                this.loading = true;
                try {
                    await this.$wire.call(this.confirmAction);
                } finally {
                    this.loading = false;
                    this.show = false;
                }
                return;
            }

            // 2. Se for Promise-based (window.$confirm await)
            if (this._resolve) {
                this._resolve(true);
                this._resolve = null;
            }

            // 3. Se foi fornecida uma função de callback
            if (typeof this._onConfirm === 'function') {
                try {
                    this.loading = true;
                    const result = await this._onConfirm();
                    if (result !== false) {
                        this.show = false;
                    }
                } catch (error) {
                    console.error('Erro ao executar onConfirm:', error);
                } finally {
                    this.loading = false;
                }
                return;
            }

            // 4. Se foi fornecido o ID de um formulário ou seletor
            if (this._targetForm) {
                const form = typeof this._targetForm === 'string'
                    ? (document.getElementById(this._targetForm) || document.querySelector(this._targetForm))
                    : this._targetForm;

                if (form && form.tagName === 'FORM') {
                    this.loading = true;
                    this.show = false;
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                    return;
                }
            }

            // 5. Se onConfirm for uma string com o ID de um formulário existente
            if (typeof this._onConfirm === 'string') {
                const element = document.getElementById(this._onConfirm) || document.querySelector(this._onConfirm);
                if (element && element.tagName === 'FORM') {
                    this.loading = true;
                    this.show = false;
                    element.requestSubmit ? element.requestSubmit() : element.submit();
                    return;
                }
            }

            // 6. Se for método Livewire disparado via evento
            if (this._livewireMethod) {
                this.loading = true;
                try {
                    if (this._livewireComponentId && window.Livewire?.find) {
                        const component = window.Livewire.find(this._livewireComponentId);
                        if (component) {
                            await component.call(this._livewireMethod, ...this._livewireParams);
                        }
                    } else if (window.Livewire?.dispatch) {
                        window.Livewire.dispatch(this._livewireMethod, ...this._livewireParams);
                    }
                } catch (error) {
                    console.error('Erro ao executar método Livewire:', error);
                } finally {
                    this.loading = false;
                    this.show = false;
                }
                return;
            }

            this.show = false;
        }
    }"
    {{-- Sincroniza show caso seja passado dinamicamente via prop Livewire --}}
    @if ($attributes->has('show') || $show)
        x-init="
            $watch('$wire.showDeleteModal', v => { if (v !== undefined) show = v; });
            $watch('$wire.showModal', v => { if (v !== undefined) show = v; });
        "
    @endif
    x-on:open-modal.window="
        const d = Array.isArray($event.detail) ? $event.detail[0] : $event.detail;
        if (typeof d === 'object' && d !== null && (d.title || d.message || d.onConfirm || d.name === 'global-confirm' || d.targetForm || d.livewireMethod)) {
            open(d);
        }
    "
    x-on:open-confirm-modal.window="open(Array.isArray($event.detail) ? $event.detail[0] : $event.detail)"
    x-on:open-confirm.window="open(Array.isArray($event.detail) ? $event.detail[0] : $event.detail)"
    x-on:confirm.window="open(Array.isArray($event.detail) ? $event.detail[0] : $event.detail)"
    x-on:close-modal.window="if ($event.detail === 'global-confirm' || $event.detail?.name === 'global-confirm') close()"
    x-on:keydown.escape.window="close()"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[100] overflow-y-auto px-4 py-6 sm:px-0 flex items-center justify-center"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="global-confirm-title"
    aria-describedby="global-confirm-desc"
    style="display: none;"
>
    {{-- Backdrop escurecido suave com blur --}}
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

    {{-- Dialog Card --}}
    <div
        x-show="show"
        x-on:click.stop
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full max-w-lg transform overflow-hidden rounded-2xl border border-gray-200/90 bg-[var(--surface)] text-left shadow-2xl transition-all sm:my-8 dark:border-gray-800"
    >
        {{-- Cabeçalho com Ícone Dinâmico e Botão Fechar --}}
        <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-5 dark:border-gray-800/80">
            <div class="flex items-center gap-3.5">
                {{-- Ícone Danger / Perigo --}}
                <div
                    x-show="type === 'danger'"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-600 dark:border-red-900/40 dark:bg-red-950/60 dark:text-red-400"
                    aria-hidden="true"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>

                {{-- Ícone Warning / Alerta --}}
                <div
                    x-show="type === 'warning'"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 dark:border-amber-900/40 dark:bg-amber-950/60 dark:text-amber-400"
                    aria-hidden="true"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>

                {{-- Ícone Success / Sucesso --}}
                <div
                    x-show="type === 'success'"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-600 dark:border-emerald-900/40 dark:bg-emerald-950/60 dark:text-emerald-400"
                    aria-hidden="true"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>

                {{-- Ícone Info / Informativo --}}
                <div
                    x-show="type === 'info'"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-600 dark:border-blue-900/40 dark:bg-blue-950/60 dark:text-blue-400"
                    aria-hidden="true"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </div>

                <div>
                    <h3
                        id="global-confirm-title"
                        x-text="title"
                        class="text-base font-semibold text-gray-900 dark:text-white"
                    ></h3>
                    <p
                        x-show="type === 'danger' && !isAlert"
                        class="mt-0.5 text-xs text-gray-500 dark:text-gray-400"
                    >
                        Esta ação não poderá ser desfeita.
                    </p>
                </div>
            </div>

            {{-- Botão Fechar (X) --}}
            <button
                type="button"
                x-on:click="close()"
                :disabled="loading"
                class="app-icon-button -mr-2 text-gray-400 transition-colors hover:text-gray-600 disabled:opacity-50 dark:text-gray-400 dark:hover:text-gray-200"
                aria-label="Fechar modal"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Mensagem / Conteúdo --}}
        <div class="px-6 py-5">
            <p
                id="global-confirm-desc"
                x-text="message"
                class="text-sm leading-relaxed text-gray-600 dark:text-gray-300"
            ></p>
        </div>

        {{-- Rodapé com Ações (Cancelar / Confirmar) --}}
        <div class="flex flex-col-reverse gap-2 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:justify-end sm:gap-3 dark:border-gray-800/80 dark:bg-gray-900/40">
            {{-- Botão Cancelar (ocultado se for apenas alert) --}}
            <button
                x-ref="cancelButton"
                x-show="!isAlert"
                type="button"
                x-on:click="close()"
                :disabled="loading"
                class="secondary-button"
            >
                <span x-text="cancelText"></span>
            </button>

            {{-- Botão Confirmar / Ação Principal --}}
            <button
                x-ref="confirmButton"
                type="button"
                x-on:click="handleConfirm()"
                :disabled="loading"
                :class="confirmButtonClass ? confirmButtonClass : {
                    'danger-button': type === 'danger',
                    'primary-button': type === 'success',
                    'inline-flex items-center justify-center gap-2 rounded-lg bg-amber-600 px-3.5 py-1.5 text-sm font-medium text-white transition-colors hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60': type === 'warning',
                    'inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-3.5 py-1.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60': type === 'info'
                }"
            >
                {{-- Spinner de carregamento --}}
                <svg
                    x-show="loading"
                    class="h-4 w-4 animate-spin text-white"
                    fill="none"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <span x-text="loading ? 'Processando...' : confirmText"></span>
            </button>
        </div>
    </div>
</div>
