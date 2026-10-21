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

<div class="min-h-screen w-full bg-emerald-50 px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full overflow-hidden border-b border-slate-200 bg-white">
        <div class="bg-green-800 px-6 py-8 text-white sm:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.32em] text-sky-200">Inventário</p>
        </div>

        <div class="grid gap-8 px-6 py-8 sm:px-8 lg:grid-cols-[1.2fr_0.8fr]">
            <form wire:submit.prevent="submit" class="space-y-6">
                @if (session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="nome" class="mb-2 block text-sm font-medium text-slate-700">Nome</label>
                        <input id="nome" type="text" wire:model.defer="nome" placeholder="Ex.: Furadeira de bancada" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                        @error('nome') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="patrimonio" class="mb-2 block text-sm font-medium text-slate-700">Patrimônio</label>
                        <input id="patrimonio" type="text" wire:model.defer="patrimonio" placeholder="Opcional" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                        @error('patrimonio') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="quantidade" class="mb-2 block text-sm font-medium text-slate-700">Quantidade</label>
                        <input id="quantidade" type="number" min="0" wire:model.defer="quantidade" placeholder="0" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                        @error('quantidade') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="categoria" class="mb-2 block text-sm font-medium text-slate-700">Categoria</label>
                        <select id="categoria" wire:model.defer="categoria" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                            <option value="">Selecione</option>
                            <option value="maquina">Máquina</option>
                            <option value="insumo">Insumo</option>
                            <option value="componente">Componente</option>
                            <option value="ferramenta">Ferramenta</option>
                            <option value="materia prima">Matéria prima</option>
                        </select>
                        @error('categoria') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="disponibilidade" class="mb-2 block text-sm font-medium text-slate-700">Disponibilidade</label>
                        <select id="disponibilidade" wire:model.defer="disponibilidade" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                            <option value="disponivel">Disponível para Empréstimo</option>
                            <option value="exclusivo para uso local">Exclusivo para uso local</option>
                        </select>
                        @error('disponibilidade') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ativo" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                        <select id="ativo" wire:model.defer="ativo" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                            <option value="manutenção">Em manutenção</option>
                        </select>
                        @error('ativo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="descricao" class="mb-2 block text-sm font-medium text-slate-700">Descrição</label>
                        <textarea id="descricao" wire:model.defer="descricao" rows="5" placeholder="Descreva o item, aplicação e observações importantes." class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-sky-500 focus:bg-white focus:ring-sky-500"></textarea>
                        @error('descricao') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('inventario') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Voltar para a lista
                    </a>

                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Cadastrar item
                    </button>
                </div>
            </form>

            <aside class="rounded-[1.75rem] border border-slate-200 bg-green-600 p-6">
                <p class="text-lg font-semibold uppercase tracking-[0.28em] py-4 text-white">Dicas rápidas</p>
                
                <div class="mt-5 space-y-4 text-sm text-slate-600">
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="font-semibold text-slate-900">Patrimônio é opcional.</p>
                        <p class="mt-1">Caso não exista um Patrimônio real vinculado a Instituição,
                         deixe o campo <strong>Patrimônio</strong> vazio, que o sistema criará automaticamente um patrimônio unico para auxiliar na busca do item pelo sistema.</p>
                    </div>

                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="font-semibold text-slate-900">Disponibilidade.</p>
                        <p class="mt-1">Escolha a disponibilidade do item para empréstimo. Caso o item não esteja disponível, selecione a opção <strong>Exclusivo para Uso Local</strong>.</p>
                    </div>

                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="font-semibold text-slate-900">Descrição.</p>
                        <p class="mt-1">Crie uma descrição clara e objetiva do item, incluindo informações importantes como aplicação ou observações.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>