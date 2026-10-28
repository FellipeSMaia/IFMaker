<?php

namespace App\Livewire\Inventario;

use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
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

        $this->dispatch('open-modal', [
            'title' => 'Confirmar exclusão',
            'message' => "Tem certeza que deseja excluir o item '{$item->nome}'? Esta ação removerá o item do inventário.",
            'type' => 'danger',
            'confirmText' => 'Excluir',
            'cancelText' => 'Cancelar',
            'livewireMethod' => 'deleteItem',
            'params' => [$item->id],
        ]);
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

        $item = Item::findOrFail($itemId);
        $item->ativo = 'inativo';
        $item->save();
        $item->delete();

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

    public function render(): View
    {
        return view('livewire.inventario.index');
    }
}
