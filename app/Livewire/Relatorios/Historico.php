<?php

namespace App\Livewire\Relatorios;

use App\Models\Item;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Historico extends Component
{
    public ?string $dataInicial = null;

    public ?string $dataFinal = null;

    public string $tipo = 'todos';

    public ?int $itemId = null;

    public function gerarPdf(): void
    {
        $this->validate([
            'dataInicial' => ['nullable', 'date_format:Y-m-d'],
            'dataFinal' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:dataInicial',
            ],
            'tipo' => [
                'required',
                Rule::in([
                    'todos',
                    'emprestimo',
                    'devolucao',
                    'perda',
                    'troca',
                    'cadastro_item',
                    'edicao_item',
                    'exclusao_item',
                ]),
            ],
            'itemId' => [
                'nullable',
                'integer',
                'exists:itens,id',
            ],
        ]);

        $parametros = array_filter([
            'data_inicial' => $this->dataInicial,
            'data_final' => $this->dataFinal,
            'tipo' => $this->tipo,
            'item_id' => $this->itemId,
        ], fn ($valor) => $valor !== null && $valor !== '');

        $this->redirect(
            route('relatorios.historico.pdf', $parametros)
        );
    }

    public function limparFiltros(): void
    {
        $this->reset([
            'dataInicial',
            'dataFinal',
            'itemId',
        ]);

        $this->tipo = 'todos';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.relatorios.historico', [
            'itensFiltro' => Item::query()
                ->orderBy('nome')
                ->get(['id', 'nome', 'patrimonio']),
        ]);
    }
}
