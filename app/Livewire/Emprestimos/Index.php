<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';

    public string $statusFiltro = 'todos';

    #[Computed]
    public function emprestimosAtivos(): Collection
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->where('status', 'aprovado')
            ->when(trim($this->search) !== '', function ($query): void {
                $termo = '%'.trim($this->search).'%';
                $query->where(function ($query) use ($termo): void {
                    $query
                        ->where('aluno_nome', 'like', $termo)
                        ->orWhere('aluno_matricula', 'like', $termo)
                        ->orWhereHas('item', fn ($itemQuery) => $itemQuery->where('nome', 'like', $termo))
                        ->orWhereHasMorph('solicitante', ['App\\Models\\User'], fn ($solicitanteQuery) => $solicitanteQuery->where('name', 'like', $termo))
                        ->orWhereHasMorph('solicitante', ['App\\Models\\Monitor'], fn ($solicitanteQuery) => $solicitanteQuery->where('nome', 'like', $termo));
                });
            })
            ->when($this->statusFiltro === 'atrasado', fn ($query) => $query->whereNotNull('data_devolucao')->where('data_devolucao', '<', now()))
            ->when($this->statusFiltro === 'no_prazo', fn ($query) => $query->where(function ($query): void {
                $query->whereNull('data_devolucao')->orWhere('data_devolucao', '>=', now());
            }))
            ->latest('data_emissao')
            ->get();
    }

    #[Computed]
    public function resumo(): array
    {
        return [
            'ativos' => Emprestimo::query()->where('status', 'aprovado')->count(),
            'pendentes' => Emprestimo::query()->where('status', 'pendente')->count(),
            'finalizados' => Emprestimo::query()->where('status', 'devolvido')->count(),
        ];
    }

    #[On('emprestimos-atualizados')]
    public function atualizarEmprestimos(): void
    {
        unset($this->emprestimosAtivos, $this->resumo);
    }

    public function isOverdue(Emprestimo $emprestimo): bool
    {
        return $emprestimo->data_devolucao?->isPast() ?? false;
    }

    public function render(): View
    {
        return view('livewire.emprestimos.index');
    }
}
