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

<div class="min-h-screen w-full bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full border-b border-slate-200 bg-white p-6 sm:p-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Cadastrar Empréstimo</h1>
            </div>
            <div>
                <a href="{{ route('emprestimos') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">Voltar</a>

                @can('manage-monitors')
                    <a href="{{ route('emprestimos.manage') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">Gerenciar solicitações</a>
                @endcan
            </div>
            
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        <form wire:submit.prevent="save" class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="aluno_nome" class="mb-2 block text-sm font-medium text-slate-700">Nome do aluno</label>
                <input id="aluno_nome" type="text" wire:model.defer="aluno_nome" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                @error('aluno_nome') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="aluno_matricula" class="mb-2 block text-sm font-medium text-slate-700">Matrícula do aluno</label>
                <input id="aluno_matricula" type="text" wire:model.defer="aluno_matricula" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                @error('aluno_matricula') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="itemSearch" class="mb-2 block text-sm font-medium text-slate-700">Buscar item</label>
                <input id="itemSearch" type="search" wire:model.live.debounce.300ms="itemSearch" placeholder="Nome ou patrimônio" class="mb-3 w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                <select id="item_id" wire:model.live="item_id" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                    <option value="">Selecione um item</option>
                    @foreach ($this->itens as $item)
                        <option value="{{ $item->id }}">{{ $item->nome }} | Patrimônio: {{ $item->patrimonio ?? 'Sem patrimônio' }} | Estoque: {{ $item->quantidade }}</option>
                    @endforeach
                </select>
                @if ($item_id)
                    <p class="mt-3 text-sm text-slate-600">Item selecionado: <strong>{{ $itemNome }}</strong> · Patrimônio: <strong>{{ $itemPatrimonio }}</strong></p>
                @endif
                @error('item_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="quantidade" class="mb-2 block text-sm font-medium text-slate-700">Quantidade solicitada</label>
                <input id="quantidade" type="number" min="1" wire:model.defer="quantidade" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                <p class="mt-2 text-xs text-slate-500">A quantidade precisa ser menor que o estoque disponível.</p>
                @error('quantidade') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="motivo" class="mb-2 block text-sm font-medium text-slate-700">Motivo</label>
                <input id="motivo" type="text" wire:model.defer="motivo" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                @error('motivo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_emissao" class="mb-2 block text-sm font-medium text-slate-700">Data de emissão</label>
                <input id="data_emissao" type="datetime-local" wire:model.defer="data_emissao" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                @error('data_emissao') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data_devolucao" class="mb-2 block text-sm font-medium text-slate-700">Data de devolução</label>
                <input id="data_devolucao" type="datetime-local" wire:model.defer="data_devolucao" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                @error('data_devolucao') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Registrar empréstimo</button>
            </div>
        </form>
    </div>
</div>