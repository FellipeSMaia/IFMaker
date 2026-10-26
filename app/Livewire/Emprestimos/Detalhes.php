<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Detalhes extends Component
{
    public ?int $emprestimoId = null;
    public bool $modoEdicao = false;
    public bool $mostrarFinalizacao = false;
    public string $cenarioFinalizacao = 'total';
    public string $dataDevolucao = '';
    public int $quantidadeDevolvida = 0;
    public string $observacoesDevolucao = '';
    public ?int $itemSubstitutoId = null;
    public string $itemSubstitutoBusca = '';
    public bool $cadastrarItemSubstituto = false;
    public string $novoItemNome = '';
    public string $novoItemPatrimonio = '';
    public string $novoItemCategoria = 'insumo';
    public string $novoItemDescricao = '';

    #[On('abrir-detalhes-emprestimo')]
    public function abrir(int $id): void
    {
        $emprestimo = Emprestimo::query()->findOrFail($id);

        $this->resetValidation();
        $this->resetFinalizacao();
        $this->emprestimoId = $emprestimo->id;
        $this->dataDevolucao = $emprestimo->data_devolucao->format('Y-m-d\\TH:i');
    }

    public function fechar(): void
    {
        $this->reset();
        $this->cenarioFinalizacao = 'total';
        $this->novoItemCategoria = 'insumo';
    }

    public function ativarEdicao(): void
    {
        Gate::authorize('manage-monitors');
        abort_unless($this->emprestimo?->status === 'aprovado', 422);
        $this->modoEdicao = true;
    }

    public function cancelarEdicao(): void
    {
        $this->modoEdicao = false;
        $this->resetValidation();

        if ($this->emprestimo) {
            $this->dataDevolucao = $this->emprestimo->data_devolucao->format('Y-m-d\\TH:i');
        }
    }

    public function salvarEdicao(): void
    {
        Gate::authorize('manage-monitors');
        $emprestimo = $this->emprestimoOrFail();
        abort_unless($emprestimo->status === 'aprovado', 422);

        $this->validate([
            'dataDevolucao' => ['required', 'date', 'after:'.$emprestimo->data_emissao->format('Y-m-d H:i:s')],
        ]);

        $emprestimo->update(['data_devolucao' => $this->dataDevolucao]);
        $this->modoEdicao = false;
        $this->dispatch('emprestimos-atualizados');
        session()->flash('success', 'Empréstimo atualizado com sucesso.');
    }

    public function abrirFinalizacao(): void
    {
        Gate::authorize('manage-monitors');
        abort_unless($this->emprestimo?->status === 'aprovado', 422);

        $this->resetValidation();
        $this->resetFinalizacao();
        $this->mostrarFinalizacao = true;
    }

    public function cancelarFinalizacao(): void
    {
        $this->resetFinalizacao();
        $this->resetValidation();
    }

    public function finalizar(): void
    {
        Gate::authorize('manage-monitors');
        $emprestimo = $this->emprestimoOrFail();
        abort_unless($emprestimo->status === 'aprovado', 422);

        $rules = [
            'cenarioFinalizacao' => ['required', Rule::in(['total', 'perda', 'troca'])],
        ];

        if ($this->cenarioFinalizacao === 'perda') {
            $rules['quantidadeDevolvida'] = ['required', 'integer', 'min:0', 'lt:'.$emprestimo->quantidade];
            $rules['observacoesDevolucao'] = ['required', 'string', 'max:2000'];
        }

        if ($this->cenarioFinalizacao === 'troca') {
            $rules['quantidadeDevolvida'] = ['required', 'integer', 'min:1', 'max:'.$emprestimo->quantidade];
            $rules['observacoesDevolucao'] = ['nullable', 'string', 'max:2000'];
            $rules['itemSubstitutoId'] = $this->cadastrarItemSubstituto
                ? ['nullable']
                : ['required', 'integer', 'exists:itens,id', Rule::notIn([$emprestimo->item_id])];
            if ($this->cadastrarItemSubstituto) {
                $rules['novoItemNome'] = ['required', 'string', 'max:255'];
                $rules['novoItemPatrimonio'] = ['nullable', 'string', 'max:255', Rule::unique('itens', 'patrimonio')];
                $rules['novoItemCategoria'] = ['required', Rule::in(['maquina', 'insumo', 'componente', 'ferramenta', 'materia prima'])];
                $rules['novoItemDescricao'] = ['nullable', 'string', 'max:2000'];
            }
        }

        $this->validate($rules);

        DB::transaction(function () use ($emprestimo): void {
            $lockedLoan = Emprestimo::query()->lockForUpdate()->findOrFail($emprestimo->id);
            abort_unless($lockedLoan->status === 'aprovado', 422);

            $returned = $this->cenarioFinalizacao === 'total'
                ? $lockedLoan->quantidade
                : $this->quantidadeDevolvida;

            $replacement = null;
            if ($this->cenarioFinalizacao === 'troca') {
                $replacement = $this->cadastrarItemSubstituto
                    ? Item::create([
                        'nome' => $this->novoItemNome,
                        'patrimonio' => $this->novoItemPatrimonio ?: null,
                        'categoria' => $this->novoItemCategoria,
                        'quantidade' => 0,
                        'ativo' => 'ativo',
                        'disponibilidade' => 'disponivel',
                        'descricao' => $this->novoItemDescricao ?: null,
                    ])
                    : Item::query()->lockForUpdate()->findOrFail($this->itemSubstitutoId);

                $replacement->increment('quantidade', $returned);
            } else {
                $lockedLoan->item()->lockForUpdate()->firstOrFail()->increment('quantidade', $returned);
            }

            $lockedLoan->update([
                'status' => 'devolvido',
                'quantidade_devolvida' => $returned,
                'quantidade_perdida' => $lockedLoan->quantidade - $returned,
                'tipo_devolucao' => $this->cenarioFinalizacao,
                'observacoes_devolucao' => $this->observacoesDevolucao ?: null,
                'item_substituto_id' => $replacement?->id,
                'data_devolucao_real' => now(),
            ]);
        });

        $message = match ($this->cenarioFinalizacao) {
            'perda' => 'Empréstimo finalizado com perda/avaria registrada.',
            'troca' => $this->cadastrarItemSubstituto
                ? 'Item cadastrado no inventário e empréstimo finalizado.'
                : 'Item substituto registrado e empréstimo finalizado.',
            default => 'Empréstimo finalizado com devolução total.',
        };

        session()->flash('success', $message);
        $this->dispatch('emprestimos-atualizados');
        $this->fechar();
    }

    public function cancelarEmprestimo(): void
    {
        Gate::authorize('manage-monitors');

        $cancelado = DB::transaction(function (): bool {
            $emprestimo = Emprestimo::query()->lockForUpdate()->findOrFail($this->emprestimoId);

            if ($emprestimo->status !== 'aprovado') {
                return false;
            }

            $emprestimo->item()->lockForUpdate()->firstOrFail()->increment('quantidade', $emprestimo->quantidade);
            $emprestimo->update(['status' => 'cancelado']);

            return true;
        });

        if ($cancelado) {
            session()->flash('success', 'Empréstimo cancelado e estoque atualizado.');
            $this->dispatch('emprestimos-atualizados');
            $this->fechar();
        }
    }

    #[Computed]
    public function emprestimo(): ?Emprestimo
    {
        return $this->emprestimoId
            ? Emprestimo::query()->with(['item', 'itemSubstituto', 'solicitante'])->find($this->emprestimoId)
            : null;
    }

    #[Computed]
    public function itensSubstitutos(): Collection
    {
        $busca = trim($this->itemSubstitutoBusca);

        return Item::query()
            ->where('ativo', 'ativo')
            ->when($busca !== '', function ($query) use ($busca): void {
                $query->where(function ($query) use ($busca): void {
                    $query->where('nome', 'like', "%{$busca}%")
                        ->orWhere('patrimonio', 'like', "%{$busca}%");
                });
            })
            ->orderBy('nome')
            ->get();
    }

    private function emprestimoOrFail(): Emprestimo
    {
        return Emprestimo::query()->findOrFail($this->emprestimoId);
    }

    private function resetFinalizacao(): void
    {
        $this->mostrarFinalizacao = false;
        $this->cenarioFinalizacao = 'total';
        $this->quantidadeDevolvida = 0;
        $this->observacoesDevolucao = '';
        $this->itemSubstitutoId = null;
        $this->itemSubstitutoBusca = '';
        $this->cadastrarItemSubstituto = false;
        $this->novoItemNome = '';
        $this->novoItemPatrimonio = '';
        $this->novoItemCategoria = 'insumo';
        $this->novoItemDescricao = '';
    }

    public function render(): View
    {
        return view('livewire.emprestimos.detalhes');
    }
}
