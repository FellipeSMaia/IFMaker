<?php

use App\Models\Item;
use App\Models\LaboratorioItem;
use App\Models\Servico;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component
{
    use WithFileUploads;

    public $imagem = null;
    public ?int $editingId = null;
    public ?int $inventario_id = null;
    public string $especificacoes_tecnicas = '';
    public bool $showForm = false;

    public $servico_imagem = null;
    public ?int $editingServicoId = null;
    public string $servico_nome = '';
    public string $servico_tipo = '';
    public string $servico_descricao = '';
    public bool $showServicoForm = false;

    public function mount(): void
    {
        $this->resetForm();
        $this->resetServicoForm();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $vitrine = LaboratorioItem::findOrFail($id);

        $this->editingId = $vitrine->id;
        $this->inventario_id = $vitrine->inventario_id;
        $this->especificacoes_tecnicas = (string) ($vitrine->especificacoes_tecnicas ?? '');
        $this->imagem = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'inventario_id' => [
                'required',
                'integer',
                'exists:itens,id',
                Rule::unique('laboratorio_itens', 'inventario_id')->ignore($this->editingId),
            ],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'especificacoes_tecnicas' => ['nullable', 'string', 'max:5000'],
        ]);

        $vitrine = $this->editingId
            ? LaboratorioItem::findOrFail($this->editingId)
            : new LaboratorioItem;

        $vitrine->inventario_id = $this->inventario_id;
        $vitrine->especificacoes_tecnicas = $this->especificacoes_tecnicas ?: null;

        if ($this->imagem) {
            if ($vitrine->imagem_path) {
                Storage::disk('public')->delete($vitrine->imagem_path);
            }
            $vitrine->imagem_path = $this->imagem->store('laboratorio', 'public');
        }

        $vitrine->save();

        session()->flash('success', $this->editingId
            ? 'Item da vitrine atualizado com sucesso.'
            : 'Item adicionado à vitrine com sucesso.');

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $vitrine = LaboratorioItem::findOrFail($id);

        if ($vitrine->imagem_path) {
            Storage::disk('public')->delete($vitrine->imagem_path);
        }

        $vitrine->delete();
        session()->flash('success', 'Item removido da vitrine com sucesso.');
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['imagem', 'editingId', 'inventario_id', 'especificacoes_tecnicas']);
        $this->showForm = false;
    }

    public function getItensDisponiveisProperty()
    {
        return Item::query()
            ->where('ativo', 'ativo')
            ->whereDoesntHave('laboratorioItem', function ($query): void {
                $query->when($this->editingId, fn ($query) => $query->where('id', '!=', $this->editingId));
            })
            ->orderBy('nome')
            ->get();
    }

    public function getVitrineProperty()
    {
        return LaboratorioItem::query()
            ->with('inventario')
            ->latest()
            ->get();
    }

 
    public function createServico(): void
    {
        $this->resetServicoForm();
        $this->showServicoForm = true;
    }

    public function editServico(int $id): void
    {
        $servico = Servico::findOrFail($id);

        $this->editingServicoId = $servico->id;
        $this->servico_nome = $servico->nome;
        $this->servico_tipo = $servico->tipo;
        $this->servico_descricao = (string) ($servico->descricao ?? '');
        $this->servico_imagem = null;
        $this->showServicoForm = true;
    }

    public function saveServico(): void
    {
        $this->validate([
            'servico_nome' => ['required', 'string', 'max:255'],
            'servico_tipo' => ['required', 'string', 'max:255'],
            'servico_descricao' => ['nullable', 'string', 'max:5000'],
            'servico_imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $servico = $this->editingServicoId
            ? Servico::findOrFail($this->editingServicoId)
            : new Servico;

        $servico->nome = $this->servico_nome;
        $servico->tipo = $this->servico_tipo;
        $servico->descricao = $this->servico_descricao ?: null;

        if ($this->servico_imagem) {
            if ($servico->imagem_path) {
                Storage::disk('public')->delete($servico->imagem_path);
            }
            $servico->imagem_path = $this->servico_imagem->store('servicos', 'public');
        }

        $servico->save();

        session()->flash('success_servico', $this->editingServicoId
            ? 'Serviço atualizado com sucesso.'
            : 'Serviço adicionado com sucesso.');

        $this->resetServicoForm();
    }

    public function deleteServico(int $id): void
    {
        $servico = Servico::findOrFail($id);

        if ($servico->imagem_path) {
            Storage::disk('public')->delete($servico->imagem_path);
        }

        $servico->delete();
        session()->flash('success_servico', 'Serviço removido com sucesso.');
    }

    public function cancelServico(): void
    {
        $this->resetServicoForm();
    }

    protected function resetServicoForm(): void
    {
        $this->reset(['servico_imagem', 'editingServicoId', 'servico_nome', 'servico_tipo', 'servico_descricao']);
        $this->showServicoForm = false;
    }

    public function getServicosProperty()
    {
        return Servico::latest()->get();
    }
};
?>

<div class="min-h-screen bg-[#f5f7f6] px-5 py-7 lg:px-8">
    <div class="w-full space-y-10">

        <div class="space-y-6">
            <section class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="mt-1 text-xl font-semibold text-gray-900">Gerenciamento do laboratório</h1>
                    <p class="mt-1 text-xs text-gray-500">Itens em exposição e equipamentos disponíveis</p>
                </div>
                <button type="button" wire:click="create" class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ifg-700">
                    <span class="text-lg leading-none">+</span>
                    Adicionar item
                </button>
            </section>

            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif

            @if ($showForm)
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.16em] text-ifg-600">{{ $editingId ? 'Editar vitrine' : 'Nova vitrine' }}</p>
                            <h2 class="mt-1 text-lg font-semibold text-gray-900">Dados de apresentação</h2>
                        </div>
                        <button type="button" wire:click="cancel" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50">Cancelar</button>
                    </div>

                    <form wire:submit.prevent="save" class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="inventario_id" class="mb-2 block text-sm font-medium text-gray-700">Item do inventário</label>
                            <select id="inventario_id" wire:model="inventario_id" class="w-full rounded-lg border-gray-300 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 focus:border-ifg-500 focus:ring-ifg-500">
                                <option value="">Selecione um item</option>
                                @foreach ($this->itensDisponiveis as $item)
                                    <option value="{{ $item->id }}">{{ $item->nome }}{{ $item->patrimonio ? ' | '.$item->patrimonio : '' }}</option>
                                @endforeach
                            </select>
                            @error('inventario_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="imagem" class="mb-2 block text-sm font-medium text-gray-700">Imagem</label>
                            <input id="imagem" type="file" wire:model="imagem" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-600 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:text-xs file:font-semibold">
                            @error('imagem') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            @if ($imagem)
                                <img src="{{ $imagem->temporaryUrl() }}" alt="Pré-visualização" class="mt-3 h-24 w-36 rounded-lg object-cover">
                            @endif
                        </div>

                        <div class="md:col-span-2">
                            <label for="especificacoes_tecnicas" class="mb-2 block text-sm font-medium text-gray-700">Especificações técnicas</label>
                            <textarea id="especificacoes_tecnicas" wire:model="especificacoes_tecnicas" rows="4" placeholder="Dimensões, capacidade, potência ou outras informações técnicas." class="w-full rounded-lg border-gray-300 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 focus:border-ifg-500 focus:ring-ifg-500"></textarea>
                            @error('especificacoes_tecnicas') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-ifg-700 disabled:opacity-50">Salvar na vitrine</button>
                        </div>
                    </form>
                </section>
            @endif

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-gray-900">Itens publicados</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-[0.14em] text-gray-500">
                            <tr><th class="px-4 py-3 font-medium">Item</th><th class="px-4 py-3 font-medium">Imagem</th><th class="px-4 py-3 font-medium">Especificações</th><th class="px-4 py-3 font-medium">Ações</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($this->vitrine as $vitrine)
                                <tr wire:key="laboratorio-item-{{ $vitrine->id }}" class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $vitrine->inventario?->nome ?? 'Item removido' }}</td>
                                    <td class="px-4 py-3">
                                        @if ($vitrine->imagem_path)
                                            <img src="{{ url('storage/'.ltrim($vitrine->imagem_path, '/')) }}" alt="" class="h-12 w-16 rounded-md object-cover">
                                        @else
                                            <span class="text-xs text-gray-400">Sem imagem</span>
                                        @endif
                                    </td>
                                    <td class="max-w-md px-4 py-3 text-gray-600">{{ $vitrine->especificacoes_tecnicas ? Str::limit($vitrine->especificacoes_tecnicas, 100) : 'Não informado' }}</td>
                                    <td class="px-4 py-3"><div class="flex gap-2"><button type="button" wire:click="edit({{ $vitrine->id }})" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Editar</button><button type="button" wire:click="delete({{ $vitrine->id }})" wire:confirm="Remover este item da vitrine?" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Excluir</button></div></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-12 text-center text-sm text-gray-500">Nenhum item publicado na vitrine.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="space-y-6 pt-4 border-t border-gray-200">
            <section class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="mt-1 text-xl font-semibold text-gray-900">Serviços ofertados</h1>
                    <p class="mt-1 text-xs text-gray-500">Gerencie os serviços e soluções prestados pelo laboratório</p>
                </div>
                <button type="button" wire:click="createServico" class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ifg-700">
                    <span class="text-lg leading-none">+</span>
                    Adicionar serviço
                </button>
            </section>

            @if (session('success_servico'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success_servico') }}</div>
            @endif

            @if ($showServicoForm)
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.16em] text-ifg-600">{{ $editingServicoId ? 'Editar serviço' : 'Novo serviço' }}</p>
                            <h2 class="mt-1 text-lg font-semibold text-gray-900">Dados do serviço</h2>
                        </div>
                        <button type="button" wire:click="cancelServico" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50">Cancelar</button>
                    </div>

                    <form wire:submit.prevent="saveServico" class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="servico_nome" class="mb-2 block text-sm font-medium text-gray-700">Nome do serviço</label>
                            <input type="text" id="servico_nome" wire:model="servico_nome" class="w-full rounded-lg border-gray-300 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 focus:border-ifg-500 focus:ring-ifg-500" placeholder="Ex: Impressão 3D">
                            @error('servico_nome') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="servico_tipo" class="mb-2 block text-sm font-medium text-gray-700">Tipo de serviço</label>
                            <input type="text" id="servico_tipo" wire:model="servico_tipo" class="w-full rounded-lg border-gray-300 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 focus:border-ifg-500 focus:ring-ifg-500" placeholder="Ex: Prototipagem, Análise, Corte a laser...">
                            @error('servico_tipo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="servico_imagem" class="mb-2 block text-sm font-medium text-gray-700">Imagem Ilustrativa</label>
                            <input id="servico_imagem" type="file" wire:model="servico_imagem" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-600 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:text-xs file:font-semibold">
                            @error('servico_imagem') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            @if ($servico_imagem)
                                <img src="{{ $servico_imagem->temporaryUrl() }}" alt="Pré-visualização" class="mt-3 h-24 w-36 rounded-lg object-cover">
                            @endif
                        </div>

                        <div class="md:col-span-2">
                            <label for="servico_descricao" class="mb-2 block text-sm font-medium text-gray-700">Descrição do serviço</label>
                            <textarea id="servico_descricao" wire:model="servico_descricao" rows="4" placeholder="Descreva os detalhes, prazos e escopo do serviço ofertado." class="w-full rounded-lg border-gray-300 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 focus:border-ifg-500 focus:ring-ifg-500"></textarea>
                            @error('servico_descricao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-ifg-700 disabled:opacity-50">Salvar serviço</button>
                        </div>
                    </form>
                </section>
            @endif

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-gray-900">Lista de serviços</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-[0.14em] text-gray-500">
                            <tr><th class="px-4 py-3 font-medium">Serviço / Tipo</th><th class="px-4 py-3 font-medium">Imagem</th><th class="px-4 py-3 font-medium">Descrição</th><th class="px-4 py-3 font-medium">Ações</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($this->servicos as $servico)
                                <tr wire:key="servico-{{ $servico->id }}" class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900">
                                        <div class="font-medium">{{ $servico->nome }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $servico->tipo }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($servico->imagem_path)
                                            <img src="{{ url('storage/'.ltrim($servico->imagem_path, '/')) }}" alt="" class="h-12 w-16 rounded-md object-cover">
                                        @else
                                            <span class="text-xs text-gray-400">Sem imagem</span>
                                        @endif
                                    </td>
                                    <td class="max-w-md px-4 py-3 text-gray-600">{{ $servico->descricao ? Str::limit($servico->descricao, 100) : 'Sem descrição' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-2">
                                            <button type="button" wire:click="editServico({{ $servico->id }})" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Editar</button>
                                            <button type="button" wire:click="deleteServico({{ $servico->id }})" wire:confirm="Remover este serviço?" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Excluir</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-12 text-center text-sm text-gray-500">Nenhum serviço cadastrado ainda.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        
    </div>
</div>