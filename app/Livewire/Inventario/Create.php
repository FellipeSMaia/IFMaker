<?php

namespace App\Livewire\Inventario;

use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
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

    public function render(): View
    {
        return view('livewire.inventario.create');
    }
}
