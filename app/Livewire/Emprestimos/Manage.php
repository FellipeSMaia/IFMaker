<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Manage extends Component
{
    #[Computed]
    public function emprestimos(): Collection
    {
        return Emprestimo::query()
            ->with('item')
            ->where('status', 'pendente')
            ->latest()
            ->get();
    }

    public function mount(): void
    {
        Gate::authorize('manage-monitors');
    }

    public function approve(int $id): void
    {
        Gate::authorize('manage-monitors');
        $this->resetValidation('estoque');

        $approved = DB::transaction(function () use ($id): bool {
            $emprestimo = Emprestimo::query()->lockForUpdate()->findOrFail($id);

            if ($emprestimo->status !== 'pendente') {
                return false;
            }

            $item = $emprestimo->item()->lockForUpdate()->firstOrFail();

            if ($item->ativo !== 'ativo' || $item->disponibilidade !== 'disponivel' || $item->quantidade <= 0 || $emprestimo->quantidade > $item->quantidade) {
                $this->addError('estoque', "O item {$item->nome} não possui estoque suficiente para aprovação.");
                return false;
            }

            $item->decrement('quantidade', $emprestimo->quantidade);
            $emprestimo->update(['status' => 'aprovado']);

            return true;
        });

        if ($approved) {
            $this->limparAlertas();
            session()->flash('success', 'Empréstimo aprovado com sucesso.');
        }
    }

    public function deny(int $id): void
    {
        Gate::authorize('manage-monitors');

        $denied = Emprestimo::query()
            ->whereKey($id)
            ->where('status', 'pendente')
            ->update(['status' => 'negado']) > 0;

        if ($denied) {
            $this->limparAlertas();
            session()->flash('success', 'Empréstimo negado.');
        }
    }

    private function limparAlertas(): void
    {
        \App\Models\NotificacaoSistema::query()
            ->whereNull('lida_em')
            ->where(fn ($q) => $q->where('titulo', 'like', '%empréstimo%')
                ->orWhere('mensagem', 'like', '%empréstimo%')
                ->orWhere('mensagem', 'like', '%solicitou%'))
            ->update(['lida_em' => now()]);
    }

    public function render(): View
    {
        return view('livewire.emprestimos.manage');
    }
}
