
<?php

use App\Models\Item;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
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

    public function with(): array
    {
        return [
            'itensFiltro' => Item::query()
                ->orderBy('nome')
                ->get(['id', 'nome', 'patrimonio']),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl space-y-6 p-6">

    <div>
        <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wider text-emerald-700">
            <span>IFMaker</span>
            <span class="text-slate-400">/</span>
            <span>Relatórios</span>
        </div>

        <h1 class="mt-2 text-2xl font-bold text-slate-900">
            Histórico de movimentações
        </h1>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Consulte as movimentações dos empréstimos e as operações
            administrativas dos itens do inventário.
        </p>
    </div>

    <form
        wire:submit="gerarPdf"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >
        <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900">
                        Filtros do relatório
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Defina os critérios para gerar o documento.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6 p-6">

            <section>
                <h3 class="mb-4 text-sm font-bold text-slate-800">
                    Período da movimentação
                </h3>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="dataInicial"
                            class="block text-sm font-semibold text-slate-700">
                            Data inicial
                        </label>

                        <input
                            id="dataInicial"
                            type="date"
                            wire:model="dataInicial"
                            class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                        >

                        @error('dataInicial')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="dataFinal"
                            class="block text-sm font-semibold text-slate-700">
                            Data final
                        </label>

                        <input
                            id="dataFinal"
                            type="date"
                            wire:model="dataFinal"
                            class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                        >

                        @error('dataFinal')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </section>

            <div class="border-t border-slate-100"></div>

            {{-- TIPO E ITEM --}}
            <section>
                <h3 class="mb-4 text-sm font-bold text-slate-800">
                    Critérios da movimentação
                </h3>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="tipo"
                            class="block text-sm font-semibold text-slate-700">
                            Tipo de movimentação
                        </label>

                        <select
                            id="tipo"
                            wire:model="tipo"
                            class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                        >
                            <option value="todos">
                                Todas as movimentações
                            </option>

                            <optgroup label="Empréstimos">
                                <option value="emprestimo">
                                    Empréstimos
                                </option>
                                <option value="devolucao">
                                    Devoluções
                                </option>
                                <option value="perda">
                                    Perdas ou avarias
                                </option>
                                <option value="troca">
                                    Trocas de itens
                                </option>
                            </optgroup>

                            <optgroup label="Inventário">
                                <option value="cadastro_item">
                                    Cadastro de itens
                                </option>
                                <option value="edicao_item">
                                    Edição de itens
                                </option>
                                <option value="exclusao_item">
                                    Exclusão de itens
                                </option>
                            </optgroup>
                        </select>

                        @error('tipo')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="itemId"
                            class="block text-sm font-semibold text-slate-700">
                            Item do inventário
                        </label>

                        <select
                            id="itemId"
                            wire:model="itemId"
                            class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                        >
                            <option value="">
                                Todos os itens
                            </option>

                            @foreach ($itensFiltro as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nome }}
                                    {{ $item->patrimonio
                                        ? ' | '.$item->patrimonio
                                        : '' }}
                                </option>
                            @endforeach
                        </select>

                        @error('itemId')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </section>

            <div class="flex gap-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                </svg>

                <p class="text-sm leading-5 text-emerald-900">
                    O relatório reunirá os registros correspondentes
                    aos filtros selecionados, incluindo o histórico
                    administrativo quando essa opção for escolhida.
                </p>
            </div>

        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50/70 px-6 py-4 sm:flex-row sm:justify-end">

            <button
                type="button"
                wire:click="limparFiltros"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5"/>
                </svg>

                Limpar filtros
            </button>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="gerarPdf"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-60"
            >
                <svg
                    wire:loading.remove
                    wire:target="gerarPdf"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M7 21h10a2 2 0 0 0 2-2V9l-6-6H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 3v6h6M8 15h8M8 18h8"/>
                </svg>

                <svg
                    wire:loading
                    wire:target="gerarPdf"
                    class="h-5 w-5 animate-spin"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>

                <span wire:loading.remove wire:target="gerarPdf">
                    Gerar relatório PDF
                </span>

                <span wire:loading wire:target="gerarPdf">
                    Preparando relatório...
                </span>
            </button>

        </div>
    </form>

    <p class="text-center text-xs text-slate-500">
        IFMaker — Uruaçu · Sistema de gestão e controle de inventário
    </p>

</div>
