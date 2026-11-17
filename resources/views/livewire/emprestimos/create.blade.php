<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-sm font-semibold text-gray-900">Cadastrar empréstimo</h2>
            <p class="mt-0.5 text-xs text-gray-500">Registre a retirada de um equipamento do laboratório.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('emprestimos') }}" class="secondary-button">Voltar</a>
            @can('manage-monitors')
                <a href="{{ route('emprestimos.manage') }}" class="secondary-button">Gerenciar solicitações</a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save" class="card space-y-5">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="aluno_nome" class="form-label">Nome do aluno</label>
                <input id="aluno_nome" type="text" wire:model.defer="aluno_nome" class="form-input">
                @error('aluno_nome') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="aluno_matricula" class="form-label">Matrícula do aluno</label>
                <input id="aluno_matricula" type="text" inputmode="numeric" pattern="[0-9]*" wire:model.live.debounce.300ms="aluno_matricula" x-on:input="$el.value = $el.value.replace(/\D+/g, '')" class="form-input">
                @error('aluno_matricula') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2" x-data="{ dropdownOpen: false }">
                <label for="itemSearch" class="form-label">Buscar e selecionar item para empréstimo</label>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            id="itemSearch"
                            type="search"
                            wire:model.live.debounce.250ms="itemSearch"
                            @focus="dropdownOpen = true"
                            @click="dropdownOpen = true"
                            @keydown.escape="dropdownOpen = false"
                            placeholder="Buscar por nome ou patrimônio..."
                            class="form-input pl-9"
                            autocomplete="off"
                        >

                        {{-- Dropdown com resultados da busca em tempo real --}}
                        <div
                            x-show="dropdownOpen"
                            @click.outside="dropdownOpen = false"
                            x-cloak
                            x-transition
                            class="absolute left-0 right-0 z-30 mt-1 max-h-60 overflow-y-auto rounded-xl border border-gray-200 bg-white p-1 shadow-xl dark:border-gray-700 dark:bg-gray-900"
                            style="display: none;"
                        >
                            @forelse ($this->itens as $item)
                                @php($semEstoque = $item->quantidade <= 0)
                                <button
                                    type="button"
                                    @if (! $semEstoque)
                                        wire:click="selectItem({{ $item->id }})"
                                        @click="dropdownOpen = false"
                                    @endif
                                    @disabled($semEstoque)
                                    wire:key="search-item-{{ $item->id }}"
                                    @class([
                                        'flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm transition-colors',
                                        'cursor-not-allowed bg-gray-100 opacity-60 dark:bg-gray-800' => $semEstoque,
                                        'hover:bg-ifg-50 dark:hover:bg-gray-800' => ! $semEstoque,
                                        'bg-ifg-100 text-ifg-700 font-semibold ring-1 ring-inset ring-ifg-500 dark:bg-ifg-600 dark:text-white dark:ring-ifg-500' => ! $semEstoque && $item_id === $item->id,
                                    ])
                                >
                                    <div class="min-w-0">
                                        <div @class(['truncate font-medium', 'text-gray-400 dark:text-gray-500' => $semEstoque, 'text-gray-900 dark:text-white' => ! $semEstoque])>
                                            {{ $item->nome }}
                                        </div>
                                        <div class="mt-0.5 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                            <span class="font-mono">{{ $item->patrimonio ? 'Patr: ' . $item->patrimonio : 'Sem patrimônio' }}</span>
                                            <span>•</span>
                                            <span>{{ ucfirst($item->categoria) }}</span>
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        @if ($semEstoque)
                                            <span class="inline-flex items-center rounded-md bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-400/20 dark:bg-gray-800 dark:text-gray-400">
                                                0 em estoque (Indisponível)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-400">
                                                {{ $item->quantidade }} em estoque
                                            </span>
                                        @endif
                                    </div>
                                </button>
                            @empty
                                <div class="px-3 py-4 text-center text-xs text-gray-500 dark:text-gray-400">
                                    @if (filled($itemSearch))
                                        Nenhum item disponível encontrado para "{{ $itemSearch }}".
                                    @else
                                        Nenhum item disponível para empréstimo no estoque.
                                    @endif
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Select auxiliar sincronizado --}}
                    <div>
                        <select id="item_id" wire:model.live="item_id" class="form-input">
                            <option value="">Selecione na lista suspensa...</option>
                            @foreach ($this->itens as $item)
                                <option value="{{ $item->id }}" @disabled($item->quantidade <= 0)>
                                    {{ $item->nome }} | Patr: {{ $item->patrimonio ?? 'S/N' }} | Qtd: {{ $item->quantidade }}{{ $item->quantidade <= 0 ? ' (Indisponível)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Exibição do Item Selecionado em Destaque --}}
                @if ($item_id)
                    <div class="mt-3 flex items-center justify-between rounded-xl border border-ifg-500 bg-ifg-100 px-4 py-3 text-sm text-ifg-700 shadow-sm dark:border-ifg-500 dark:bg-ifg-600 dark:text-white">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-ifg-600 text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold">{{ $itemNome }}</div>
                                <div class="text-xs text-ifg-700 dark:text-ifg-100">
                                    Patrimônio: <span class="font-mono font-medium">{{ $itemPatrimonio }}</span>
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            wire:click="clearItem"
                            class="text-xs font-semibold text-red-600 hover:text-red-700 hover:underline dark:text-red-400"
                        >
                            Trocar item
                        </button>
                    </div>
                @endif
                @error('item_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="quantidade" class="form-label">Quantidade solicitada</label>
                <input id="quantidade" type="number" min="1" wire:model.defer="quantidade" class="form-input">
                <p class="mt-1 text-xs text-gray-400">A quantidade solicitada pode ser de até o total disponível em estoque.</p>
                @error('quantidade') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="motivo" class="form-label">Motivo</label>
                <input id="motivo" type="text" wire:model.defer="motivo" class="form-input">
                @error('motivo') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_emissao" class="form-label">Data de emissão</label>
                <input id="data_emissao" type="datetime-local" wire:model.defer="data_emissao" class="form-input">
                @error('data_emissao') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_devolucao" class="form-label">Data de devolução</label>
                <input id="data_devolucao" type="datetime-local" wire:model.defer="data_devolucao" class="form-input">
                @error('data_devolucao') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('emprestimos') }}" class="secondary-button">Cancelar</a>
            <button type="submit" class="primary-button">Registrar empréstimo</button>
        </div>
    </form>
</div>
