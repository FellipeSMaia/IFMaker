@php
    $filtrosStatus = [
        'todos' => ['Todos', $this->itensResumo->count()],
        'disponivel' => ['Disponíveis p/ empréstimo', $this->itensResumo->filter(fn ($item) => $item->ativo === 'ativo' && $item->disponibilidade === 'disponivel' && $item->quantidade > 0)->count()],
        'ativo' => ['Ativos', $this->itensResumo->where('ativo', 'ativo')->count()],
        'manutencao' => ['Manutenção', $this->itensResumo->where('ativo', 'manutenção')->count()],
        'inativo' => ['Inativos', $this->itensResumo->where('ativo', 'inativo')->count()],
    ];
@endphp

<div class="page-stack-sm">
    <div class="page-actions">
        <div class="filter-group">
            @foreach ($filtrosStatus as $valor => [$rotulo, $total])
                <button
                    type="button"
                    wire:click="filtrarStatus('{{ $valor }}')"
                    wire:key="filtro-status-{{ $valor }}"
                    @class(['filter-button inline-flex items-center gap-1.5', 'is-active' => $statusFiltro === $valor])
                >
                    {{ $rotulo }}
                    <span @class(['font-mono', 'text-white/80' => $statusFiltro === $valor, 'text-gray-400' => $statusFiltro !== $valor])>{{ $total }}</span>
                </button>
            @endforeach

            <label class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white py-0.5 pl-3 pr-0.5 text-xs font-medium text-gray-500">
                Categoria
                <select
                    wire:model.live="categoriaFiltro"
                    class="rounded-md border-0 bg-gray-50 py-1 pl-2 pr-7 text-xs font-medium text-gray-700 focus:ring-2 focus:ring-ifg-500"
                >
                    <option value="todas">Todas ({{ $this->itensResumo->pluck('categoria')->unique()->count() }})</option>
                    @foreach ($this->itensResumo->pluck('categoria')->unique()->sort() as $categoria)
                        <option value="{{ $categoria }}">{{ ucfirst($categoria) }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <a href="{{ route('inventario.create') }}" class="primary-button shrink-0">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Novo Item
        </a>
    </div>

    <div class="data-table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patrimônio</th>
                    <th>Equipamento</th>
                    <th>Categoria</th>
                    <th class="!text-center">Qtd.</th>
                    <th>Disponibilidade</th>
                    <th>Status</th>
                    <th>Atualização</th>
                    <th class="!text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($this->itens as $item)
                    @php($semEstoque = $item->quantidade <= 0)
                    <tr
                        wire:key="item-{{ $item->id }}"
                        @class([
                            '!bg-gray-100/80 opacity-50 grayscale transition-opacity hover:opacity-80 dark:!bg-gray-800/40' => $semEstoque,
                        ])
                    >
                        <td class="whitespace-nowrap font-mono text-xs !text-gray-500">{{ $item->patrimonio ?? '—' }}</td>
                        <td class="max-w-xs">
                            <div @class(['truncate font-medium', 'text-gray-500 dark:text-gray-400' => $semEstoque, 'text-gray-900' => ! $semEstoque])>{{ $item->nome }}</div>
                            <div class="mt-0.5 truncate text-xs text-gray-500">
                                {{ $item->descricao ? Str::limit($item->descricao, 70) : 'Sem descrição' }}
                            </div>
                        </td>
                        <td @class(['!text-gray-400' => $semEstoque])>{{ ucfirst($item->categoria) }}</td>
                        <td @class(['text-center font-mono', '!text-gray-400 font-semibold' => $semEstoque, '!text-gray-900' => ! $semEstoque])>{{ $item->quantidade }}</td>
                        <td>
                            @if ($semEstoque)
                                <span class="status-badge bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                    Sem estoque
                                </span>
                            @else
                                <span @class([
                                    'status-badge',
                                    'bg-emerald-100 text-emerald-800' => $item->disponibilidade === 'disponivel',
                                    'bg-blue-100 text-blue-800' => $item->disponibilidade === 'exclusivo para uso local',
                                ])>
                                    {{ $item->disponibilidade === 'disponivel' ? 'Disponível' : 'Uso local' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <span @class([
                                'status-badge',
                                'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300' => $semEstoque,
                                'bg-emerald-100 text-emerald-800' => ! $semEstoque && $item->ativo === 'ativo',
                                'bg-amber-100 text-amber-800' => ! $semEstoque && $item->ativo === 'manutenção',
                                'bg-red-100 text-red-700' => ! $semEstoque && $item->ativo === 'inativo',
                            ])>
                                {{ $semEstoque ? 'Desativado (0)' : ($item->ativo === 'manutenção' ? 'Manutenção' : ucfirst($item->ativo)) }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap text-xs !text-gray-500">{{ $item->updated_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('inventario.edit', $item) }}" class="secondary-button px-3 py-1 text-xs">
                                    Editar
                                </a>
                                <button
                                    type="button"
                                    x-data
                                    @click="$dispatch('open-modal', {
                                        title: 'Confirmar exclusão',
                                        message: 'Tem certeza que deseja excluir o item \'{{ addslashes($item->nome) }}\'? Esta ação removerá o item do inventário.',
                                        type: 'danger',
                                        confirmText: 'Excluir',
                                        cancelText: 'Cancelar',
                                        onConfirm: () => $wire.deleteItem({{ $item->id }})
                                    })"
                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-1 text-xs font-medium text-red-700 transition-colors hover:bg-red-100"
                                >
                                    Excluir
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($this->itens->isEmpty())
            <div class="empty-state">Nenhum item encontrado.</div>
        @endif

        <div class="p-4 border-t border-gray-200">
            {{ $this->itens->links() }}
        </div>
    </div>
</div>
