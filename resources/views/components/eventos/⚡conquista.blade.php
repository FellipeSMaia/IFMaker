<?php


use App\Models\Conquista;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;
    public string $deleteTitle = ''; // Variável adicionada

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

    public function create(): void { $this->resetForm(); $this->showForm = true; }

    public function edit(int $id): void
    {
        $conquista = Conquista::findOrFail($id);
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
        $conquista = $this->editingId ? Conquista::findOrFail($this->editingId) : new Conquista();
        
        $conquista->titulo = $this->titulo;
        $conquista->descricao = $this->descricao;
        $conquista->link = $this->link ?: null;

        if ($this->imagem) {
            if ($conquista->imagem) Storage::disk('public')->delete($conquista->imagem);
            $conquista->imagem = $this->imagem->store('conquistas', 'public');
        }
        
        $conquista->save();
        session()->flash('success', $this->editingId ? 'Conquista atualizada!' : 'Conquista adicionada!');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $conquista = Conquista::findOrFail($id);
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
        if (! $this->deleteId) return;
        $conquista = Conquista::findOrFail($this->deleteId);
        if ($conquista->imagem) Storage::disk('public')->delete($conquista->imagem);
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
        return Conquista::latest()->get();
    }
};
?>

<!-- HTML DO GERENCIADOR DE CONQUISTAS -->
<div class="min-h-screen w-full bg-[#f5f7f6] px-4 py-5 sm:px-5 lg:px-6">
    <div class="w-full space-y-5">
        <section class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-xl font-semibold text-gray-900">Gerenciamento de Conquistas</h1>
            <button wire:click="create" class="rounded-lg bg-ifg-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-ifg-700">+ Nova Conquista</button>
        </section>

        @if (session('success'))
            <div class="rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800 border border-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($this->conquistas as $conquista)
                <article class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                    <div class="h-40 bg-gray-100">
                        @if($conquista->imagem)
                            <img src="{{ Storage::url($conquista->imagem) }}" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900">{{ $conquista->titulo }}</h3>
                        <p class="mt-1 text-xs text-gray-500 line-clamp-2">{{ $conquista->descricao }}</p>
                        <div class="mt-4 flex gap-3 border-t border-gray-100 pt-3">
                            <button wire:click="edit({{ $conquista->id }})" class="text-xs font-semibold text-ifg-600 hover:underline">Editar</button>
                            <button wire:click="confirmDelete({{ $conquista->id }})" class="text-xs font-semibold text-red-600 hover:underline">Excluir</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- MODAL DO FORMULÁRIO -->
        @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6">
                <h2 class="text-lg font-bold mb-4">{{ $editingId ? 'Editar' : 'Nova' }} Conquista</h2>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Título</label>
                        <input wire:model="titulo" class="mt-1 w-full rounded-lg border border-gray-200 p-2 text-sm">
                        @error('titulo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Descrição</label>
                        <textarea wire:model="descricao" rows="3" class="mt-1 w-full rounded-lg border border-gray-200 p-2 text-sm"></textarea>
                        @error('descricao') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Link externo (Opcional)</label>
                        <input wire:model="link" type="url" placeholder="https://..." class="mt-1 w-full rounded-lg border border-gray-200 p-2 text-sm">
                        @error('link') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Imagem (Opcional)</label>
                        <input type="file" wire:model="imagem" class="mt-1 block w-full text-xs">
                        @error('imagem') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" wire:click="$set('showForm', false)" class="rounded-lg border px-4 py-2 text-sm">Cancelar</button>
                        <button type="submit" class="rounded-lg bg-ifg-600 px-4 py-2 text-sm text-white">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if ($showDeleteModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/40 p-4" wire:click.self="cancelDelete">
                <div class="w-full max-w-sm rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-gray-900">Excluir conquista</h3>
                            <p class="mt-1 text-xs text-gray-500">Deseja realmente excluir a conquista <strong class="text-gray-700">{{ $deleteTitle }}</strong>? Esta ação não pode ser desfeita.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" wire:click="cancelDelete" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">Cancelar</button>
                        <button type="button" wire:click="delete" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-red-700">Excluir</button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>