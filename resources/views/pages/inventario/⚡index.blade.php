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
    public function itens(): Collection
    {
        return $this->baseQuery()->get();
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
    <div class="min-h-screen w-full bg-[#f5f7f6] px-5 py-7 lg:px-8">

        <div class="w-full space-y-6">

            <div class="border-b border-gray-200 bg-white px-5 py-5 sm:px-6">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900">Inventário</h1>
                    </div>

                    <a
                        href="{{ route('inventario.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-ifg-700"
                    >
                        <span class="text-lg leading-none">+</span>
                        Novo item
                    </a>
                </div>

                <div class="mt-5 flex flex-wrap gap-2">

                    <button type="button" wire:click="filtrarStatus('todos')" @class([
                        'inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-left transition',
                        'border-ifg-600 bg-ifg-50 ring-1 ring-ifg-600/20' => $statusFiltro === 'todos',
                        'border-gray-200 bg-gray-50 hover:border-ifg-300' => $statusFiltro !== 'todos',
                    ])>
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Total de itens
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->count() }}
                        </p>
                    </button>

                    <button type="button" wire:click="filtrarStatus('disponivel')" @class([
                        'inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-left transition',
                        'border-ifg-600 bg-ifg-50 ring-1 ring-ifg-600/20' => $statusFiltro === 'disponivel',
                        'border-gray-200 bg-gray-50 hover:border-ifg-300' => $statusFiltro !== 'disponivel',
                    ])>
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Disponíveis para Empréstimo
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->filter(fn ($item) => $item->ativo === 'ativo' && $item->disponibilidade === 'disponivel' && $item->quantidade > 0)->count() }}
                        </p>
                    </button>

                    <div class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2">
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Categorias
                        </p>

                        <select wire:model.live="categoriaFiltro" class="rounded-md border-gray-200 bg-white px-2 py-1 text-xs font-semibold text-gray-700 focus:border-ifg-500 focus:ring-ifg-500">
                            <option value="todas">Todas</option>
                            @foreach ($this->itensResumo->pluck('categoria')->unique()->sort() as $categoria)
                                <option value="{{ $categoria }}">{{ ucfirst($categoria) }}</option>
                            @endforeach
                        </select>

                        <span class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->pluck('categoria')->unique()->count() }}
                        </span>
                    </div>

                    <button type="button" wire:click="filtrarStatus('ativo')" @class([
                        'inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-left transition',
                        'border-emerald-600 bg-emerald-50 ring-1 ring-emerald-600/20' => $statusFiltro === 'ativo',
                        'border-emerald-200 bg-emerald-50 hover:border-emerald-400' => $statusFiltro !== 'ativo',
                    ])>
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Ativos
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->where('ativo', 'ativo')->count() }}
                        </p>
                    </button>

                    <button type="button" wire:click="filtrarStatus('manutencao')" @class([
                        'inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-left transition',
                        'border-amber-600 bg-amber-50 ring-1 ring-amber-600/20' => $statusFiltro === 'manutencao',
                        'border-amber-200 bg-amber-50 hover:border-amber-400' => $statusFiltro !== 'manutencao',
                    ])>
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Em manutenção
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->where('ativo', 'manutenção')->count() }}
                        </p>
                    </button>

                    <button type="button" wire:click="filtrarStatus('inativo')" @class([
                        'inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-left transition',
                        'border-red-600 bg-red-50 ring-1 ring-red-600/20' => $statusFiltro === 'inativo',
                        'border-red-200 bg-red-50 hover:border-red-400' => $statusFiltro !== 'inativo',
                    ])>
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">
                            Inativos
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $this->itensResumo->where('ativo', 'inativo')->count() }}
                        </p>
                    </button>

                </div>

            </div>


            <div class="mt-6">

                @if ($this->itens->isEmpty())

                        <div class="rounded-xl border border-dashed border-slate-300 bg-white px-5 py-10 text-center text-sm text-slate-500">
                        Nenhum item cadastrado ainda.
                    </div>

                @else

                    <div class="overflow-hidden border-y border-gray-200 bg-white">

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-100 text-left text-sm">

                                <thead class="bg-gray-50 text-xs uppercase tracking-[0.16em] text-gray-500">

                                    <tr>
                                        <th class="px-4 py-3 font-medium">ID</th>
                                        <th class="px-4 py-3 font-medium">Equipamento</th>
                                        <th class="px-4 py-3 font-medium">Categoria</th>
                                        <th class="px-4 py-3 text-center font-medium">Qtd.</th>
                                        <th class="px-4 py-3 font-medium">Disponibilidade P/ Empréstimo</th>
                                        <th class="px-4 py-3 font-medium">Status</th>
                                        <th class="px-4 py-3 font-medium">Atualização</th>
                                        <th class="px-4 py-3 font-medium">Ações</th>
                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-gray-50 bg-white">

                                    @foreach ($this->itens as $item)

                                        <tr
                                            wire:key="item-{{ $item->id }}"
                                            class="transition hover:bg-gray-50"
                                        >

                                            <td class="px-4 py-3 font-mono text-xs text-gray-500">
                                                {{ $item->patrimonio ?? '—' }}
                                            </td>

                                            <td class="max-w-xs px-4 py-3 font-medium text-gray-900">
                                                <div class="truncate">{{ $item->nome }}</div>
                                                <div class="mt-0.5 max-w-sm truncate text-xs font-normal text-gray-500">
                                                    {{ $item->descricao ? Str::limit($item->descricao, 70) : 'Sem descrição' }}
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $item->categoria }}
                                            </td>

                                            <td class="px-4 py-3 text-center font-mono text-gray-900">
                                                {{ $item->quantidade }}
                                            </td>

                                            <td class="px-4 py-3">
                                                <span @class([
                                                    'inline-flex rounded-md px-2.5 py-1 text-xs font-medium',
                                                    'bg-emerald-100 text-emerald-800' => $item->disponibilidade === 'disponivel',
                                                    'bg-slate-100 text-slate-700' => $item->disponibilidade === 'exclusivo para uso local',
                                                ])>
                                                    {{ $item->disponibilidade }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3">
                                                <span @class([
                                                    'inline-flex rounded-md px-2.5 py-1 text-xs font-medium',
                                                    'bg-emerald-100 text-emerald-800' => $item->ativo === 'ativo',
                                                    'bg-amber-100 text-amber-800' => $item->ativo === 'manutenção',
                                                    'bg-red-100 text-red-700' => $item->ativo === 'inativo',
                                                ])>
                                                    {{ $item->ativo === 'manutenção' ? 'Manutenção' : ucfirst($item->ativo) }}
                                                </span>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-3 text-xs text-gray-500">
                                                {{ $item->updated_at?->format('d/m/Y H:i') ?? '—' }}
                                            </td>

                                            <td class="px-4 py-3">

                                                <div class="flex items-center gap-2">

                                                    <a
                                                        href="{{ route('inventario.edit', $item) }}"
                                                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:border-ifg-200 hover:bg-ifg-50 hover:text-ifg-700"
                                                    >
                                                        Editar
                                                    </a>

                                                    <button
                                                        type="button"
                                                        wire:click="confirmDelete({{ $item->id }})"
                                                        class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                                    >
                                                        Excluir
                                                    </button>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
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
    </div>
