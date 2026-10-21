<?php

use App\Models\Emprestimo;
use App\Models\Item;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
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
};
?>

<div>
    @if ($this->emprestimo)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" wire:click.self="fechar">
            <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div><p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-600">Detalhes do empréstimo</p><h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $this->emprestimo->item->nome }}</h2></div>
                <button type="button" wire:click="fechar" class="text-2xl text-slate-400 hover:text-slate-700" aria-label="Fechar">&times;</button>
            </div>

            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="font-semibold text-slate-500">Responsável</dt><dd>{{ $this->emprestimo->solicitante?->name ?? $this->emprestimo->solicitante?->nome ?? 'Não identificado' }}</dd></div>
                <div><dt class="font-semibold text-slate-500">Aluno</dt><dd>{{ $this->emprestimo->aluno_nome }} ({{ $this->emprestimo->aluno_matricula }})</dd></div>
                <div><dt class="font-semibold text-slate-500">Item</dt><dd>{{ $this->emprestimo->item->nome }}<br><span class="text-slate-500">Patrimônio: {{ $this->emprestimo->item->patrimonio ?? 'Sem patrimônio' }}</span></dd></div>
                <div><dt class="font-semibold text-slate-500">Quantidade</dt><dd>{{ $this->emprestimo->quantidade }}</dd></div>
                <div><dt class="font-semibold text-slate-500">Emissão</dt><dd>{{ $this->emprestimo->data_emissao->format('d/m/Y H:i') }}</dd></div>
                <div><dt class="font-semibold text-slate-500">Devolução prevista</dt><dd>{{ $this->emprestimo->data_devolucao->format('d/m/Y H:i') }}</dd></div>
                <div><dt class="font-semibold text-slate-500">Motivo</dt><dd>{{ $this->emprestimo->motivo }}</dd></div>
            </dl>

            @if ($this->modoEdicao)
                <div class="mt-6 border-t border-slate-200 pt-6"><label for="detalhes-data-devolucao" class="block text-sm font-semibold text-slate-700">Data de devolução</label><input id="detalhes-data-devolucao" type="datetime-local" wire:model.defer="dataDevolucao" class="mt-2 w-full rounded-2xl border-slate-300 px-4 py-3">@error('dataDevolucao') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror</div>
                <div class="mt-6 flex justify-end gap-3"><button type="button" wire:click="cancelarEdicao" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancelar</button><button type="button" wire:click="salvarEdicao" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Salvar alterações</button></div>
            @elseif (! $this->mostrarFinalizacao)
                <div class="mt-6 flex flex-wrap justify-end gap-3">@can('manage-monitors')<button type="button" wire:click="ativarEdicao" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Editar</button><button type="button" wire:click="cancelarEmprestimo" wire:confirm="Deseja cancelar este empréstimo?" class="rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white">Cancelar empréstimo</button><button type="button" wire:click="abrirFinalizacao" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Finalizar empréstimo</button>@endcan</div>
            @endif

            @if ($this->mostrarFinalizacao)
                <div class="mt-6 border-t border-slate-200 pt-6"><h3 class="text-lg font-semibold text-slate-900">Condição da devolução</h3><div class="mt-4 grid gap-3 sm:grid-cols-3"><label class="rounded-2xl border p-4"><input type="radio" name="cenarioFinalizacao" wire:model.live="cenarioFinalizacao" value="total"> <span class="font-semibold">Devolução total</span></label><label class="rounded-2xl border p-4"><input type="radio" name="cenarioFinalizacao" wire:model.live="cenarioFinalizacao" value="perda"> <span class="font-semibold">Perda ou avaria</span></label><label class="rounded-2xl border p-4"><input type="radio" name="cenarioFinalizacao" wire:model.live="cenarioFinalizacao" value="troca"> <span class="font-semibold">Troca de item</span></label></div>
                    @if ($cenarioFinalizacao !== 'total')
                        <div class="mt-5"><label for="quantidadeDevolvida" class="block text-sm font-semibold text-slate-700">Quantidade efetivamente devolvida</label><input id="quantidadeDevolvida" type="number" min="0" max="{{ $this->emprestimo->quantidade }}" wire:model.defer="quantidadeDevolvida" class="mt-2 w-full rounded-2xl border-slate-300 px-4 py-3">@error('quantidadeDevolvida') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror</div>
                    @endif
                    @if ($cenarioFinalizacao === 'perda' || $cenarioFinalizacao === 'troca')
                        <div class="mt-4"><label for="observacoesDevolucao" class="block text-sm font-semibold text-slate-700">Observações da devolução</label><textarea id="observacoesDevolucao" wire:model.defer="observacoesDevolucao" rows="3" class="mt-2 w-full rounded-2xl border-slate-300 px-4 py-3"></textarea>@error('observacoesDevolucao') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror</div>
                    @endif
                    @if ($cenarioFinalizacao === 'troca')
                        <div class="mt-4"><label class="flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" wire:model.live="cadastrarItemSubstituto"> Cadastrar novo item no inventário</label>@if (! $cadastrarItemSubstituto)<input type="search" wire:model.live.debounce.300ms="itemSubstitutoBusca" placeholder="Buscar item substituto" class="mt-3 w-full rounded-2xl border-slate-300 px-4 py-3"><select wire:model.defer="itemSubstitutoId" class="mt-3 w-full rounded-2xl border-slate-300 px-4 py-3"><option value="">Selecione o item substituto</option>@foreach ($this->itensSubstitutos as $item)<option value="{{ $item->id }}">{{ $item->nome }}{{ $item->patrimonio ? ' | '.$item->patrimonio : '' }}</option>@endforeach</select>@else<div class="mt-3 grid gap-3 sm:grid-cols-2"><input wire:model.defer="novoItemNome" placeholder="Nome do novo item" class="rounded-2xl border-slate-300 px-4 py-3"><input wire:model.defer="novoItemPatrimonio" placeholder="Patrimônio opcional" class="rounded-2xl border-slate-300 px-4 py-3"><select wire:model.defer="novoItemCategoria" class="rounded-2xl border-slate-300 px-4 py-3"><option value="insumo">Insumo</option><option value="maquina">Máquina</option><option value="componente">Componente</option><option value="ferramenta">Ferramenta</option><option value="materia prima">Matéria prima</option></select><textarea wire:model.defer="novoItemDescricao" placeholder="Descrição opcional" class="rounded-2xl border-slate-300 px-4 py-3"></textarea></div>@endif</div>
                    @endif
                    <div class="mt-6 flex justify-end gap-3"><button type="button" wire:click="cancelarFinalizacao" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Voltar</button><button type="button" wire:click="finalizar" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Confirmar finalização</button></div>
                </div>
            @endif
            </div>
        </div>
    @endif
</div>
