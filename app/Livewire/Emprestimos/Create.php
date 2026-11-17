<?php

namespace App\Livewire\Emprestimos;

use App\Models\Emprestimo;
use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Create extends Component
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

    public function updatedAlunoMatricula(string $value): void
    {
        $this->aluno_matricula = preg_replace('/\D+/', '', $value) ?? '';
    }

    protected function messages(): array
    {
        return ['aluno_matricula.regex' => 'A matrícula deve conter apenas números.'];
    }

    protected function itemTemPendencia(int $itemId): bool
    {
        return Emprestimo::query()->where('item_id', $itemId)->where('status', 'pendente')->exists();
    }

    public function updatedItemId(?int $itemId, ?string $key = null): void
    {
        $item = $itemId ? Item::query()->whereKey($itemId)->first() : null;

        $this->itemNome = $item?->nome ?? '';
        $this->itemPatrimonio = $item?->patrimonio ?? 'Sem patrimônio';
        $this->resetValidation(['item_id', 'quantidade']);
    }

    public function selectItem(int $itemId): void
    {
        $item = Item::query()->whereKey($itemId)->first();

        if (! $item || $item->quantidade <= 0) {
            return;
        }

        if ($this->itemTemPendencia($itemId)) {
            $this->addError('item_id', 'Este item já possui uma solicitação de empréstimo pendente.');
            return;
        }

        $this->item_id = $itemId;
        $this->updatedItemId($itemId);
    }

    public function clearItem(): void
    {
        $this->item_id = null;
        $this->itemNome = '';
        $this->itemPatrimonio = '';
        $this->itemSearch = '';
    }

    #[Computed]
    public function itens(): Collection
    {
        $search = trim($this->itemSearch);

        return Item::query()
            ->whereNotIn('id', Emprestimo::query()->where('status', 'pendente')->select('item_id'))
            ->where(function ($q) {
                $q->where('ativo', 'ativo')
                  ->orWhere('ativo', 'Ativo');
            })
            ->where(function ($q) {
                $q->where('disponibilidade', 'disponivel')
                  ->orWhere('disponibilidade', 'disponível');
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $lower = mb_strtolower($search);
                    $query
                        ->where('nome', 'like', "%{$search}%")
                        ->orWhere('patrimonio', 'like', "%{$search}%")
                        ->orWhereRaw('LOWER(nome) LIKE ?', ["%{$lower}%"])
                        ->orWhereRaw('LOWER(patrimonio) LIKE ?', ["%{$lower}%"]);
                });
            })
            ->orderByRaw('CASE WHEN quantidade > 0 THEN 0 ELSE 1 END')
            ->orderBy('nome')
            ->get();
    }

    public function rules(): array
    {
        return [
            'aluno_nome' => ['required', 'string', 'max:255'],
            'aluno_matricula' => ['required', 'string', 'regex:/^\d+$/', 'max:255'],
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

            if ($item->quantidade <= 0 || $this->quantidade > $item->quantidade) {
                throw ValidationException::withMessages([
                    'quantidade' => "A quantidade solicitada não pode ser maior que o estoque disponível ({$item->quantidade}).",
                ]);
            }

            if ($this->itemTemPendencia($item->id)) {
                throw ValidationException::withMessages([
                    'item_id' => 'Este item já possui uma solicitação de empréstimo pendente.',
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

    public function render(): View
    {
        return view('livewire.emprestimos.create');
    }
}
