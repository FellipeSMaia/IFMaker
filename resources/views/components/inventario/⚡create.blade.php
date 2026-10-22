<?php

use App\Models\Item;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public string $nome = '';
    public string $patrimonio = '';
    public string $categoria = '';
    public string $quantidade = '';
    public string $disponibilidade = 'disponivel';
    public string $ativo = 'ativo';
    public string $descricao = '';

    public function submit(): void
    {
        $this->patrimonio = trim($this->patrimonio);

        $this->validate([
            'nome' => 'required|string|max:255',
            'patrimonio' => ['nullable', 'string', 'max:255', 'unique:itens,patrimonio'],
            'categoria' => ['required', Rule::in(['maquina', 'insumo', 'componente', 'ferramenta', 'materia prima'])],
            'quantidade' => 'required|integer|min:0',
            'disponibilidade' => ['required', Rule::in(['disponivel', 'exclusivo para uso local'])],
            'ativo' => ['required', Rule::in(['ativo', 'inativo', 'manutenção'])],
            'descricao' => 'nullable|string|max:2000',
        ]);

        $patrimonio = filled($this->patrimonio)
            ? $this->patrimonio
            : $this->generatePatrimonioId();

        Item::create([
            'nome' => $this->nome,
            'patrimonio' => $patrimonio,
            'categoria' => $this->categoria,
            'quantidade' => $this->quantidade,
            'disponibilidade' => $this->disponibilidade,
            'ativo' => $this->ativo,
            'descricao' => $this->descricao ?: null,
        ]);

        $this->reset(['nome', 'patrimonio', 'categoria', 'quantidade', 'disponibilidade', 'ativo', 'descricao']);
        $this->disponibilidade = 'disponivel';
        $this->ativo = 'ativo';

        session()->flash('success', 'Item cadastrado com sucesso.');

        $this->redirectRoute('inventario');
    }

    protected function generatePatrimonioId(): string
    {
        $lastNumber = Item::query()
            ->where('patrimonio', 'like', 'IF-%')
            ->pluck('patrimonio')
            ->map(function (?string $patrimonio): ?int {
                if ($patrimonio === null) {
                    return null;
                }

                if (! preg_match('/^IF-(\d{5})$/', $patrimonio, $matches)) {
                    return null;
                }

                return (int) $matches[1];
            })
            ->filter()
            ->max() ?? 0;

        $nextNumber = $lastNumber + 1;

        do {
            $generated = 'IF-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Item::query()->where('patrimonio', $generated)->exists());

        return $generated;
    }
};
?>

<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-sm font-semibold text-gray-900">Novo item</h2>
            <p class="mt-0.5 text-xs text-gray-500">Cadastre um equipamento, insumo ou ferramenta no inventário.</p>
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
                        <option value="disponivel">Disponível para Empréstimo</option>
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
                <button type="submit" class="primary-button">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Cadastrar item
                </button>
            </div>
        </form>

        <aside class="card self-start">
            <div class="card-heading">
                <div class="flex items-center gap-2.5">
                    <div class="card-icon">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="card-title">Dicas rápidas</div>
                        <div class="card-subtitle">Antes de cadastrar</div>
                    </div>
                </div>
            </div>

            <div class="space-y-3 text-xs leading-relaxed text-gray-500">
                <div class="rounded-lg border border-ifg-100 bg-ifg-50/70 p-3.5">
                    <p class="font-semibold text-ifg-800">Patrimônio é opcional.</p>
                    <p class="mt-1 text-ifg-700">Caso não exista um Patrimônio real vinculado a Instituição,
                        deixe o campo <strong>Patrimônio</strong> vazio, que o sistema criará automaticamente um patrimônio unico para auxiliar na busca do item pelo sistema.</p>
                </div>

                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3.5">
                    <p class="font-semibold text-gray-900">Disponibilidade.</p>
                    <p class="mt-1">Escolha a disponibilidade do item para empréstimo. Caso o item não esteja disponível, selecione a opção <strong>Exclusivo para Uso Local</strong>.</p>
                </div>

                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3.5">
                    <p class="font-semibold text-gray-900">Descrição.</p>
                    <p class="mt-1">Crie uma descrição clara e objetiva do item, incluindo informações importantes como aplicação ou observações.</p>
                </div>
            </div>
        </aside>
    </div>
</div>
