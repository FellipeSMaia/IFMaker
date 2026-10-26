<?php

namespace App\Livewire\Eventos;

use App\Models\Conquista as ConquistaModel;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Conquista extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;
    public string $deleteTitle = '';

    public string $titulo = '';
    public string $descricao = '';
    public $imagem = null;
    public string $link = '';

    public function mount(): void
    {
        abort_unless(auth('web')->check() || auth('monitor')->check(), 403);
    }

    protected function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string|max:1000',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link' => 'nullable|url|max:255',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $conquista = ConquistaModel::findOrFail($id);
        $this->editingId = $conquista->id;
        $this->titulo = $conquista->titulo;
        $this->descricao = $conquista->descricao;
        $this->imagem = null;
        $this->showForm = true;
        $this->link = (string) ($conquista->link ?? '');
    }

    public function save(): void
    {
        $this->validate();
        $conquista = $this->editingId ? ConquistaModel::findOrFail($this->editingId) : new ConquistaModel();

        $conquista->titulo = $this->titulo;
        $conquista->descricao = $this->descricao;
        $conquista->link = $this->link ?: null;

        if ($this->imagem) {
            if ($conquista->imagem) {
                Storage::disk('public')->delete($conquista->imagem);
            }
            $conquista->imagem = $this->imagem->store('conquistas', 'public');
        }

        $conquista->save();
        session()->flash('success', $this->editingId ? 'Conquista atualizada!' : 'Conquista adicionada!');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $conquista = ConquistaModel::findOrFail($id);
        $this->deleteId = $id;
        $this->deleteTitle = $conquista->titulo;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteTitle = '';
    }

    public function delete(): void
    {
        if (! $this->deleteId) {
            return;
        }

        $conquista = ConquistaModel::findOrFail($this->deleteId);
        $conquista->delete();

        session()->flash('success', 'Conquista removida com sucesso.');
        $this->cancelDelete();
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'titulo', 'descricao', 'imagem', 'link']);
        $this->showForm = false;
        $this->resetValidation();
    }

    public function getConquistasProperty()
    {
        return ConquistaModel::latest()->get();
    }

    public function render(): View
    {
        return view('livewire.eventos.conquista');
    }
}
