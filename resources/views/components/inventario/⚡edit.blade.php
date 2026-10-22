<?php

use App\Models\Item;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public Item $item;

    public string $nome = '';
    public string $patrimonio = '';
    public string $categoria = '';
    public string $quantidade = '';
    public string $disponibilidade = 'disponivel';
    public string $ativo = 'ativo';
    public string $descricao = '';

    public function mount(Item $item): void
    {
        $this->item = $item;
        $this->nome = $item->nome;
        $this->patrimonio = (string) ($item->patrimonio ?? '');
        $this->categoria = $item->categoria;
        $this->quantidade = (string) $item->quantidade;
        $this->disponibilidade = $item->disponibilidade;
        $this->ativo = $item->ativo;
        $this->descricao = (string) ($item->descricao ?? '');
    }

    public function submit(): void
    {
        $this->validate([
            'nome' => 'required|string|max:255',
            'patrimonio' => ['nullable', 'string', 'max:255', Rule::unique('itens', 'patrimonio')->ignore($this->item->id)],
            'categoria' => ['required', Rule::in(['maquina', 'insumo', 'componente', 'ferramenta', 'materia prima'])],
            'quantidade' => 'required|integer|min:0',
            'disponibilidade' => ['required', Rule::in(['disponivel', 'exclusivo para uso local'])],
            'ativo' => ['required', Rule::in(['ativo', 'inativo', 'manutenção'])],
            'descricao' => 'nullable|string|max:2000',
        ]);

        $this->item->update([
            'nome' => $this->nome,
            'patrimonio' => filled($this->patrimonio) ? $this->patrimonio : null,
            'categoria' => $this->categoria,
            'quantidade' => $this->quantidade,
            'disponibilidade' => $this->disponibilidade,
            'ativo' => $this->ativo,
            'descricao' => $this->descricao ?: null,
        ]);

        session()->flash('success', 'Item atualizado com sucesso.');
        $this->redirectRoute('inventario');
    }
};
?>

<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-sm font-semibold text-gray-900">Editar item</h2>
            <p class="mt-0.5 text-xs text-gray-500">Atualize os dados do item no inventário.</p>
        </div>
        <a href="{{ route('inventario') }}" class="secondary-button shrink-0">Voltar para a lista</a>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form wire:submit.prevent="submit" class="card space-y-5">
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="nome" class="form-label">Nome</label>
                    <input id="nome" type="text" wire:model.defer="nome" placeholder="Ex.: Furadeira de bancada" class="form-input">
                    @error('nome') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="patrimonio" class="form-label">Patrimônio</label>
                    <input id="patrimonio" type="text" wire:model.defer="patrimonio" placeholder="Opcional" class="form-input">
                    @error('patrimonio') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input id="quantidade" type="number" min="0" wire:model.defer="quantidade" placeholder="0" class="form-input">
                    @error('quantidade') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="categoria" class="form-label">Categoria</label>
                    <select id="categoria" wire:model.defer="categoria" class="form-input">
                        <option value="">Selecione</option>
                        <option value="maquina">Máquina</option>
                        <option value="insumo">Insumo</option>
                        <option value="componente">Componente</option>
                        <option value="ferramenta">Ferramenta</option>
                        <option value="materia prima">Matéria prima</option>
                    </select>
                    @error('categoria') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="disponibilidade" class="form-label">Disponibilidade</label>
                    <select id="disponibilidade" wire:model.defer="disponibilidade" class="form-input">
                        <option value="disponivel">Disponível</option>
                        <option value="exclusivo para uso local">Exclusivo para uso local</option>
                    </select>
                    @error('disponibilidade') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="ativo" class="form-label">Status</label>
                    <select id="ativo" wire:model.defer="ativo" class="form-input">
                        <option value="ativo">Ativo</option>
                        <option value="inativo">Inativo</option>
                        <option value="manutenção">Em manutenção</option>
                    </select>
                    @error('ativo') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea id="descricao" wire:model.defer="descricao" rows="5" placeholder="Descreva o item, aplicação e observações importantes." class="form-input"></textarea>
                    @error('descricao') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('inventario') }}" class="secondary-button">Cancelar</a>
                <button type="submit" class="primary-button">Salvar alterações</button>
            </div>
        </form>

        <aside class="card self-start">
            <div class="card-heading">
                <div class="flex items-center gap-2.5">
                    <div class="card-icon">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <div>
                        <div class="card-title">Resumo do item</div>
                        <div class="card-subtitle">Dados atuais</div>
                    </div>
                </div>
            </div>

            <dl class="divide-y divide-gray-100 text-xs">
                <div class="py-2.5 first:pt-0">
                    <dt class="font-medium text-gray-500">Nome</dt>
                    <dd class="mt-0.5 text-sm font-medium text-gray-900">{{ $nome }}</dd>
                </div>
                <div class="py-2.5">
                    <dt class="font-medium text-gray-500">Patrimônio</dt>
                    <dd class="mt-0.5 font-mono text-sm text-gray-900">{{ $patrimonio ?: 'Não informado' }}</dd>
                </div>
                <div class="py-2.5 last:pb-0">
                    <dt class="font-medium text-gray-500">Disponibilidade</dt>
                    <dd class="mt-1">
                        <span @class([
                            'status-badge',
                            'bg-emerald-100 text-emerald-800' => $disponibilidade === 'disponivel',
                            'bg-blue-100 text-blue-800' => $disponibilidade !== 'disponivel',
                        ])>{{ $disponibilidade === 'disponivel' ? 'Disponível' : ucfirst($disponibilidade) }}</span>
                    </dd>
                </div>
            </dl>
        </aside>
    </div>
</div>
