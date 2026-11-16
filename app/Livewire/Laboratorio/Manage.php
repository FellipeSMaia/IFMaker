<?php

namespace App\Livewire\Laboratorio;

use App\Models\Item;
use App\Models\LaboratorioItem;
use App\Models\Servico;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Manage extends Component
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
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $item = Item::find($value);
                    $existingInventarioId = $this->editingId
                        ? LaboratorioItem::whereKey($this->editingId)->value('inventario_id')
                        : null;

                    if ($item && $item->quantidade <= 0 && (int) $existingInventarioId !== (int) $value) {
                        $fail('O item selecionado está com estoque zerado e desativado para esta ação.');
                    }
                },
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

    public function render(): View
    {
        return view('livewire.laboratorio.manage');
    }
}
