<?php

use App\Models\Emprestimo;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;


new #[Layout('layouts.app')] class extends Component
{
    public string $aluno_nome = '';
    public string $aluno_matricula = '';
    public ?int $item_id = null;
    public int $quantidade = 1;
    public string $data_emissao = '';
    public string $data_devolucao = '';
    public string $motivo = '';
    public string $itemSearch = '';
    public string $itemNome = '';
    public string $itemPatrimonio = '';

    public function mount(): void
    {
        $this->data_emissao = now()->format('Y-m-d\\TH:i');
        $this->data_devolucao = now()->addDay()->format('Y-m-d\\TH:i');
    }

    public function updatedItemId(?int $itemId, ?string $key = null): void
    {
        $item = $itemId ? Item::query()->whereKey($itemId)->first() : null;

        $this->itemNome = $item?->nome ?? '';
        $this->itemPatrimonio = $item?->patrimonio ?? 'Sem patrimônio';
        $this->resetValidation('quantidade');
    }

    #[Computed]
    public function itens(): Collection
    {
        $search = trim($this->itemSearch);

        return Item::query()
            ->where('ativo', 'ativo')
            ->where('disponibilidade', 'disponivel')
            ->where('quantidade', '>', 0)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query
                        ->where('nome', 'like', "%{$search}%")
                        ->orWhere('patrimonio', 'like', "%{$search}%");
                });
            })
            ->orderBy('nome')
            ->get();
    }

    public function rules(): array
    {
        return [
            'aluno_nome' => ['required', 'string', 'max:255'],
            'aluno_matricula' => ['required', 'string', 'max:255'],
            'item_id' => ['required', 'integer', 'exists:itens,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'data_emissao' => ['required', 'date'],
            'data_devolucao' => ['required', 'date', 'after:data_emissao'],
            'motivo' => ['required', 'string', 'max:2000'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $emprestimo = DB::transaction(function (): Emprestimo {
            $item = Item::query()->lockForUpdate()->findOrFail($this->item_id);

            if ($item->ativo !== 'ativo' || $item->disponibilidade !== 'disponivel') {
                throw ValidationException::withMessages([
                    'item_id' => 'O item selecionado não está disponível para empréstimo.',
                ]);
            }

            if ($this->quantidade >= $item->quantidade) {
                throw ValidationException::withMessages([
                    'quantidade' => "A quantidade solicitada deve ser menor que o estoque disponível ({$item->quantidade}).",
                ]);
            }

            $usuario = Auth::guard('web')->user() ?? Auth::guard('monitor')->user();
            $isAdmin = $usuario instanceof \App\Models\User && Gate::forUser($usuario)->allows('manage-monitors');

            if (! $usuario) {
                abort(401);
            }

            if ($isAdmin) {
                $item->decrement('quantidade', $this->quantidade);
            }

            return Emprestimo::create([
                'aluno_nome' => $this->aluno_nome,
                'aluno_matricula' => $this->aluno_matricula,
                'item_id' => $item->id,
                'quantidade' => $this->quantidade,
                'data_emissao' => $this->data_emissao,
                'data_devolucao' => $this->data_devolucao,
                'motivo' => $this->motivo,
                'status' => $isAdmin ? 'aprovado' : 'pendente',
                'solicitante_id' => $usuario->getKey(),
                'solicitante_type' => $usuario::class,
            ]);
        });

        session()->flash('success', 'Empréstimo cadastrado com sucesso.');

        $this->redirectRoute('emprestimos.create');
    }

    
};
?>

<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-sm font-semibold text-gray-900">Cadastrar empréstimo</h2>
            <p class="mt-0.5 text-xs text-gray-500">Registre a retirada de um equipamento do laboratório.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('emprestimos') }}" class="secondary-button">Voltar</a>
            @can('manage-monitors')
                <a href="{{ route('emprestimos.manage') }}" class="secondary-button">Gerenciar solicitações</a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save" class="card space-y-5">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="aluno_nome" class="form-label">Nome do aluno</label>
                <input id="aluno_nome" type="text" wire:model.defer="aluno_nome" class="form-input">
                @error('aluno_nome') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="aluno_matricula" class="form-label">Matrícula do aluno</label>
                <input id="aluno_matricula" type="text" wire:model.defer="aluno_matricula" class="form-input">
                @error('aluno_matricula') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="itemSearch" class="form-label">Buscar item</label>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input id="itemSearch" type="search" wire:model.live.debounce.300ms="itemSearch" placeholder="Nome ou patrimônio" class="form-input pl-9">
                    </div>
                    <select id="item_id" wire:model.live="item_id" class="form-input">
                        <option value="">Selecione um item</option>
                        @foreach ($this->itens as $item)
                            <option value="{{ $item->id }}">{{ $item->nome }} | Patrimônio: {{ $item->patrimonio ?? 'Sem patrimônio' }} | Estoque: {{ $item->quantidade }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($item_id)
                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg border border-ifg-100 bg-ifg-50/70 px-3.5 py-2.5 text-xs text-ifg-800">
                        <span>Item selecionado: <strong class="font-semibold">{{ $itemNome }}</strong></span>
                        <span>Patrimônio: <strong class="font-mono font-semibold">{{ $itemPatrimonio }}</strong></span>
                    </div>
                @endif
                @error('item_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="quantidade" class="form-label">Quantidade solicitada</label>
                <input id="quantidade" type="number" min="1" wire:model.defer="quantidade" class="form-input">
                <p class="mt-1 text-xs text-gray-400">A quantidade precisa ser menor que o estoque disponível.</p>
                @error('quantidade') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="motivo" class="form-label">Motivo</label>
                <input id="motivo" type="text" wire:model.defer="motivo" class="form-input">
                @error('motivo') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_emissao" class="form-label">Data de emissão</label>
                <input id="data_emissao" type="datetime-local" wire:model.defer="data_emissao" class="form-input">
                @error('data_emissao') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_devolucao" class="form-label">Data de devolução</label>
                <input id="data_devolucao" type="datetime-local" wire:model.defer="data_devolucao" class="form-input">
                @error('data_devolucao') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('emprestimos') }}" class="secondary-button">Cancelar</a>
            <button type="submit" class="primary-button">Registrar empréstimo</button>
        </div>
    </form>
</div>
