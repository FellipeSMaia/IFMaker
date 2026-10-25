<?php

use App\Models\Item;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFiltro = 'todos';
    public string $categoriaFiltro = 'todas';
    public bool $showDeleteModal = false;

    public ?int $itemToDelete = null;

    public string $itemNameToDelete = '';

    protected array $queryString = [
        'search' => ['except' => ''],
        'statusFiltro' => ['except' => 'todos'],
        'categoriaFiltro' => ['except' => 'todas'],
    ];

    #[On('search-updated')]
    public function updateSearch(string $search): void
    {
        $this->search = $search;
        $this->resetPage();
    }

    public function filtrarStatus(string $status): void
    {
        $this->statusFiltro = $status;
        $this->resetPage();
    }

    public function filtrarCategoria(string $categoria): void
    {
        $this->categoriaFiltro = $categoria;
        $this->resetPage();
    }

    public function updatedCategoriaFiltro(): void
    {
        $this->resetPage();
    }

    public function confirmDelete(int $itemId): void
    {
        $item = Item::findOrFail($itemId);

        $this->itemToDelete = $item->id;
        $this->itemNameToDelete = $item->nome;

        $this->showDeleteModal = true;
    }

    public function deleteItem(?int $itemId = null): void
    {
        $itemId ??= $this->itemToDelete;

        if (!$itemId) {
            return;
        }

        $this->itemToDelete = null;
        $this->itemNameToDelete = '';
        $this->showDeleteModal = false;

        Item::findOrFail($itemId)->delete();

        $this->resetPage();
    }

    public function cancelDelete(): void
    {
        $this->itemToDelete = null;
        $this->itemNameToDelete = '';
        $this->showDeleteModal = false;
    }

    #[Computed]
    public function itensResumo(): Collection
    {
        return $this->querySemFiltroDeStatus()->get();
    }

    #[Computed]
    public function itens()
    {
        return $this->baseQuery()->paginate(10);
    }

    protected function baseQuery()
    {
        $query = $this->querySemFiltroDeStatus();

        if ($this->statusFiltro === 'disponivel') {
            $query
                ->where('ativo', 'ativo')
                ->where('disponibilidade', 'disponivel')
                ->where('quantidade', '>', 0);
        }

        if ($this->statusFiltro === 'ativo') {
            $query->where('ativo', 'ativo');
        }

        if ($this->statusFiltro === 'manutencao') {
            $query->where('ativo', 'manutenção');
        }

        if ($this->statusFiltro === 'inativo') {
            $query->where('ativo', 'inativo');
        }

        if ($this->categoriaFiltro !== 'todas') {
            $query->where('categoria', $this->categoriaFiltro);
        }

        return $query;
    }

    protected function querySemFiltroDeStatus()
    {
        $query = Item::query()->latest();

        $termo = trim($this->search);

        if ($termo !== '') {
            $query->where(function ($builder) use ($termo) {
                $builder
                    ->where('nome', 'like', '%' . $termo . '%')
                    ->orWhere('patrimonio', 'like', '%' . $termo . '%');
            });
        }

        return $query;
    }
};
?>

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
                    <tr wire:key="item-{{ $item->id }}">
                        <td class="whitespace-nowrap font-mono text-xs !text-gray-500">{{ $item->patrimonio ?? '—' }}</td>
                        <td class="max-w-xs">
                            <div class="truncate font-medium text-gray-900">{{ $item->nome }}</div>
                            <div class="mt-0.5 truncate text-xs text-gray-500">
                                {{ $item->descricao ? Str::limit($item->descricao, 70) : 'Sem descrição' }}
                            </div>
                        </td>
                        <td>{{ ucfirst($item->categoria) }}</td>
                        <td class="text-center font-mono !text-gray-900">{{ $item->quantidade }}</td>
                        <td>
                            <span @class([
                                'status-badge',
                                'bg-emerald-100 text-emerald-800' => $item->disponibilidade === 'disponivel',
                                'bg-blue-100 text-blue-800' => $item->disponibilidade === 'exclusivo para uso local',
                            ])>
                                {{ $item->disponibilidade === 'disponivel' ? 'Disponível' : 'Uso local' }}
                            </span>
                        </td>
                        <td>
                            <span @class([
                                'status-badge',
                                'bg-emerald-100 text-emerald-800' => $item->ativo === 'ativo',
                                'bg-amber-100 text-amber-800' => $item->ativo === 'manutenção',
                                'bg-red-100 text-red-700' => $item->ativo === 'inativo',
                            ])>
                                {{ $item->ativo === 'manutenção' ? 'Manutenção' : ucfirst($item->ativo) }}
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
                                    wire:click="confirmDelete({{ $item->id }})"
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

    <x-confirm-modal
        :show="$showDeleteModal"
        title="Confirmar exclusão"
        :message="'Tem certeza que deseja excluir o item ' . $itemNameToDelete . '?'"
        confirmText="Excluir"
        cancelText="Cancelar"
        confirmAction="deleteItem"
        cancelAction="cancelDelete"
    />
</div>
