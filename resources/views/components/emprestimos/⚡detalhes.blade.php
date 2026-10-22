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
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4" wire:click.self="fechar">
            <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl">
                <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-5 py-4">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <div class="card-icon">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-medium text-gray-500">Detalhes do empréstimo</div>
                            <h2 class="truncate text-base font-semibold text-gray-900">{{ $this->emprestimo->item->nome }}</h2>
                        </div>
                    </div>
                    <button type="button" wire:click="fechar" class="app-icon-button" aria-label="Fechar">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-5">
                    <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Responsável</dt><dd class="mt-0.5 text-gray-900">{{ $this->emprestimo->solicitante?->name ?? $this->emprestimo->solicitante?->nome ?? 'Não identificado' }}</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Aluno</dt><dd class="mt-0.5 text-gray-900">{{ $this->emprestimo->aluno_nome }} <span class="font-mono text-xs text-gray-500">({{ $this->emprestimo->aluno_matricula }})</span></dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Item</dt><dd class="mt-0.5 text-gray-900">{{ $this->emprestimo->item->nome }}<div class="font-mono text-xs text-gray-500">Patrimônio: {{ $this->emprestimo->item->patrimonio ?? 'Sem patrimônio' }}</div></dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Quantidade</dt><dd class="mt-0.5 font-mono text-gray-900">{{ $this->emprestimo->quantidade }}</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Emissão</dt><dd class="mt-0.5 font-mono text-gray-900">{{ $this->emprestimo->data_emissao->format('d/m/Y H:i') }}</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Devolução prevista</dt><dd class="mt-0.5 font-mono text-gray-900">{{ $this->emprestimo->data_devolucao->format('d/m/Y H:i') }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs font-medium text-gray-500">Motivo</dt><dd class="mt-0.5 text-gray-900">{{ $this->emprestimo->motivo }}</dd></div>
                    </dl>

                    @if ($this->modoEdicao)
                        <div class="border-t border-gray-100 pt-5">
                            <label for="detalhes-data-devolucao" class="form-label">Data de devolução</label>
                            <input id="detalhes-data-devolucao" type="datetime-local" wire:model.defer="dataDevolucao" class="form-input">
                            @error('dataDevolucao') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-actions">
                            <button type="button" wire:click="cancelarEdicao" class="secondary-button">Cancelar</button>
                            <button type="button" wire:click="salvarEdicao" class="primary-button">Salvar alterações</button>
                        </div>
                    @elseif (! $this->mostrarFinalizacao)
                        @can('manage-monitors')
                            <div class="form-actions">
                                <button type="button" wire:click="ativarEdicao" class="secondary-button">Editar</button>
                                <button type="button" wire:click="cancelarEmprestimo" wire:confirm="Deseja cancelar este empréstimo?" class="danger-button">Cancelar empréstimo</button>
                                <button type="button" wire:click="abrirFinalizacao" class="primary-button">Finalizar empréstimo</button>
                            </div>
                        @endcan
                    @endif

                    @if ($this->mostrarFinalizacao)
                        <div class="space-y-4 border-t border-gray-100 pt-5">
                            <h3 class="card-title">Condição da devolução</h3>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                @foreach (['total' => 'Devolução total', 'perda' => 'Perda ou avaria', 'troca' => 'Troca de item'] as $valor => $rotulo)
                                    <label @class([
                                        'flex cursor-pointer items-center gap-2.5 rounded-lg border p-3.5 text-sm font-medium transition-colors',
                                        'border-ifg-600 bg-ifg-50 text-ifg-800' => $cenarioFinalizacao === $valor,
                                        'border-gray-200 text-gray-700 hover:border-ifg-300' => $cenarioFinalizacao !== $valor,
                                    ])>
                                        <input type="radio" name="cenarioFinalizacao" wire:model.live="cenarioFinalizacao" value="{{ $valor }}" class="text-ifg-600 focus:ring-ifg-500">
                                        {{ $rotulo }}
                                    </label>
                                @endforeach
                            </div>

                            @if ($cenarioFinalizacao !== 'total')
                                <div>
                                    <label for="quantidadeDevolvida" class="form-label">Quantidade efetivamente devolvida</label>
                                    <input id="quantidadeDevolvida" type="number" min="0" max="{{ $this->emprestimo->quantidade }}" wire:model.defer="quantidadeDevolvida" class="form-input">
                                    @error('quantidadeDevolvida') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            @if ($cenarioFinalizacao === 'perda' || $cenarioFinalizacao === 'troca')
                                <div>
                                    <label for="observacoesDevolucao" class="form-label">Observações da devolução</label>
                                    <textarea id="observacoesDevolucao" wire:model.defer="observacoesDevolucao" rows="3" class="form-input"></textarea>
                                    @error('observacoesDevolucao') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            @if ($cenarioFinalizacao === 'troca')
                                <div class="space-y-3">
                                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                        <input type="checkbox" wire:model.live="cadastrarItemSubstituto" class="rounded border-gray-300 text-ifg-600 focus:ring-ifg-500">
                                        Cadastrar novo item no inventário
                                    </label>
                                    @if (! $cadastrarItemSubstituto)
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <input type="search" wire:model.live.debounce.300ms="itemSubstitutoBusca" placeholder="Buscar item substituto" class="form-input">
                                            <select wire:model.defer="itemSubstitutoId" class="form-input">
                                                <option value="">Selecione o item substituto</option>
                                                @foreach ($this->itensSubstitutos as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nome }}{{ $item->patrimonio ? ' | '.$item->patrimonio : '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @else
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <input wire:model.defer="novoItemNome" placeholder="Nome do novo item" class="form-input">
                                            <input wire:model.defer="novoItemPatrimonio" placeholder="Patrimônio opcional" class="form-input">
                                            <select wire:model.defer="novoItemCategoria" class="form-input">
                                                <option value="insumo">Insumo</option>
                                                <option value="maquina">Máquina</option>
                                                <option value="componente">Componente</option>
                                                <option value="ferramenta">Ferramenta</option>
                                                <option value="materia prima">Matéria prima</option>
                                            </select>
                                            <textarea wire:model.defer="novoItemDescricao" placeholder="Descrição opcional" class="form-input"></textarea>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="form-actions">
                                <button type="button" wire:click="cancelarFinalizacao" class="secondary-button">Voltar</button>
                                <button type="button" wire:click="finalizar" class="primary-button">Confirmar finalização</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
