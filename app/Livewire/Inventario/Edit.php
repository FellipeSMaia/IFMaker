<?php

namespace App\Livewire\Inventario;

use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public Item $item;

    public string $nome = '';
    public string $patrimonio = '';
    public string $categoria = '';
    public string $quantidade = '';
    public string $disponibilidade = 'disponivel';
    public string $ativo = 'ativo';
    public string $descricao = '';

    public function mount(Item $item): void
    {
        $this->item = $item;
        $this->nome = $item->nome;
        $this->patrimonio = (string) ($item->patrimonio ?? '');
        $this->categoria = $item->categoria;
        $this->quantidade = (string) $item->quantidade;
        $this->disponibilidade = $item->disponibilidade;
        $this->ativo = $item->ativo;
        $this->descricao = (string) ($item->descricao ?? '');
    }

    public function submit(): void
    {
        $this->validate([
            'nome' => 'required|string|max:255',
            'patrimonio' => ['nullable', 'string', 'max:255', Rule::unique('itens', 'patrimonio')->ignore($this->item->id)],
            'categoria' => ['required', Rule::in(['maquina', 'insumo', 'componente', 'ferramenta', 'materia prima'])],
            'quantidade' => 'required|integer|min:0',
            'disponibilidade' => ['required', Rule::in(['disponivel', 'exclusivo para uso local'])],
            'ativo' => ['required', Rule::in(['ativo', 'inativo', 'manutenção'])],
            'descricao' => 'nullable|string|max:2000',
        ]);

        $this->item->update([
            'nome' => $this->nome,
            'patrimonio' => filled($this->patrimonio) ? $this->patrimonio : null,
            'categoria' => $this->categoria,
            'quantidade' => $this->quantidade,
            'disponibilidade' => $this->disponibilidade,
            'ativo' => $this->ativo,
            'descricao' => $this->descricao ?: null,
        ]);

        session()->flash('success', 'Item atualizado com sucesso.');
        $this->redirectRoute('inventario');
    }

    public function render(): View
    {
        return view('livewire.inventario.edit');
    }
}
