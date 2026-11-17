<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use App\Models\NotificacaoSistema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';

    public string $statusFiltro = 'todos';

    public bool $alertaDispensado = false;

    #[Computed]
    public function alertaEmprestimo(): ?array
    {
        $pendentesCount = Emprestimo::query()->where('status', 'pendente')->count();
        if ($pendentesCount === 0) {
            return null;
        }

        $notificacao = NotificacaoSistema::query()
            ->whereNull('lida_em')
            ->where(function ($q) {
                if (auth()->check()) {
                    $q->where('user_id', auth()->id())->orWhereNull('user_id');
                }
            })
            ->where(function ($q) {
                $q->where('titulo', 'like', '%empréstimo%')
                    ->orWhere('titulo', 'like', '%Empréstimo%')
                    ->orWhere('mensagem', 'like', '%empréstimo%')
                    ->orWhere('mensagem', 'like', '%Empréstimo%')
                    ->orWhere('mensagem', 'like', '%solicitou%');
            })
            ->latest()
            ->first();

        if ($notificacao) {
            return [
                'titulo' => $notificacao->titulo ?? 'Alerta de empréstimo',
                'mensagem' => $notificacao->mensagem,
                'tipo' => $notificacao->tipo ?? 'warning',
            ];
        }

        return [
            'titulo' => 'Solicitações pendentes',
            'mensagem' => $pendentesCount === 1
                ? 'Existe 1 solicitação de empréstimo pendente de aprovação.'
                : "Existem {$pendentesCount} solicitações de empréstimo pendentes de aprovação.",
            'tipo' => 'info',
        ];
    }

    public function dispensarAlerta(): void
    {
        $this->alertaDispensado = true;
    }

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
    public function solicitacoesPendentes(): Collection
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->where('status', 'pendente')
            ->latest()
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
        unset($this->emprestimosAtivos, $this->resumo, $this->solicitacoesPendentes);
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
