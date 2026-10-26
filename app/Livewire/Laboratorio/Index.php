<?php

namespace App\Livewire\Laboratorio;

use App\Models\LaboratorioItem;
use App\Models\Servico;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function getItensProperty()
    {
        return LaboratorioItem::query()
            ->with('inventario')
            ->whereHas('inventario', fn ($query) => $query->where('ativo', 'ativo'))
            ->latest('id')
            ->paginate(9);
    }

    public function getServicosProperty()
    {
        return Servico::latest()->get();
    }

    public function render(): View
    {
        return view('livewire.laboratorio.index');
    }
}
