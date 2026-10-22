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
<section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-2.5">
            <div class="card-icon">
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                </svg>
            </div>
            <div>
                <h2 class="card-title">Gerenciamento de Conquistas</h2>
                <p class="card-subtitle">Prêmios e marcos do laboratório</p>
            </div>
        </div>
        <button type="button" wire:click="create" class="primary-button py-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Nova Conquista
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->conquistas as $conquista)
            <article wire:key="conquista-{{ $conquista->id }}" class="group flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white transition-all hover:-translate-y-0.5 hover:border-ifg-200 hover:shadow-md">
                <div class="h-40 bg-ifg-50">
                    @if ($conquista->imagem)
                        <img src="{{ Storage::url($conquista->imagem) }}" alt="" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <h3 class="text-sm font-semibold leading-snug text-gray-900">{{ $conquista->titulo }}</h3>
                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-gray-500">{{ $conquista->descricao }}</p>
                    <div class="mt-auto flex items-center gap-3 border-t border-gray-100 pt-3 text-xs font-semibold">
                        <button type="button" wire:click="edit({{ $conquista->id }})" class="text-ifg-700 transition-colors hover:text-ifg-600">Editar</button>
                        <button type="button" wire:click="confirmDelete({{ $conquista->id }})" class="text-red-600 transition-colors hover:text-red-700">Excluir</button>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-gray-300 py-12 text-center text-sm text-gray-400">
                Nenhuma conquista cadastrada.
            </div>
        @endforelse
    </div>

    <!-- MODAL DO FORMULÁRIO -->
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/40 p-4">
            <div class="w-full max-w-lg rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                <h2 class="mb-5 text-sm font-semibold text-gray-900">{{ $editingId ? 'Editar' : 'Nova' }} Conquista</h2>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="form-label">Título</label>
                        <input wire:model="titulo" class="form-input">
                        @error('titulo') <span class="form-error block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="form-label">Descrição</label>
                        <textarea wire:model="descricao" rows="3" class="form-input"></textarea>
                        @error('descricao') <span class="form-error block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="form-label">Link externo (Opcional)</label>
                        <input wire:model="link" type="url" placeholder="https://..." class="form-input">
                        @error('link') <span class="form-error block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="form-label">Imagem (Opcional)</label>
                        <input type="file" wire:model="imagem" class="block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-600 file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">
                        @error('imagem') <span class="form-error block">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-actions">
                        <button type="button" wire:click="$set('showForm', false)" class="secondary-button py-2">Cancelar</button>
                        <button type="submit" class="primary-button py-2">Salvar</button>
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
                    <button type="button" wire:click="cancelDelete" class="secondary-button">Cancelar</button>
                    <button type="button" wire:click="delete" class="danger-button">Excluir</button>
                </div>
            </div>
        </div>
    @endif
</section>
