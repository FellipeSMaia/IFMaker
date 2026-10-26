<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Historico extends Component
{
    #[On('emprestimos-atualizados')]
    public function atualizar(): void
    {
        unset($this->historico);
    }

    public function limparHistorico(): void
    {
        Gate::authorize('manage-monitors');

        $removidos = DB::transaction(fn (): int => Emprestimo::query()
            ->whereIn('status', ['devolvido', 'cancelado', 'negado'])
            ->delete());

        unset($this->historico);
        $this->dispatch('emprestimos-atualizados');

        if ($removidos > 0) {
            session()->flash('success', 'Histórico de empréstimos limpo com sucesso.');
        }
    }

    #[Computed]
    public function historico(): Collection
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->whereIn('status', ['devolvido', 'cancelado', 'negado'])
            ->latest('updated_at')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.emprestimos.historico');
    }
}
