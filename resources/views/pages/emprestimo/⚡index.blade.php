<?php

use App\Models\Emprestimo;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $search = '';

    public string $statusFiltro = 'todos';

    #[Computed]
    public function emprestimosAtivos(): Collection
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->where('status', 'aprovado')
            ->when(trim($this->search) !== '', function ($query): void {
                $termo = '%'.trim($this->search).'%';
                $query->where(function ($query) use ($termo): void {
                    $query
                        ->where('aluno_nome', 'like', $termo)
                        ->orWhere('aluno_matricula', 'like', $termo)
                        ->orWhereHas('item', fn ($itemQuery) => $itemQuery->where('nome', 'like', $termo))
                        ->orWhereHasMorph('solicitante', ['App\\Models\\User'], fn ($solicitanteQuery) => $solicitanteQuery->where('name', 'like', $termo))
                        ->orWhereHasMorph('solicitante', ['App\\Models\\Monitor'], fn ($solicitanteQuery) => $solicitanteQuery->where('nome', 'like', $termo));
                });
            })
            ->when($this->statusFiltro === 'atrasado', fn ($query) => $query->whereNotNull('data_devolucao')->where('data_devolucao', '<', now()))
            ->when($this->statusFiltro === 'no_prazo', fn ($query) => $query->where(function ($query): void {
                $query->whereNull('data_devolucao')->orWhere('data_devolucao', '>=', now());
            }))
            ->latest('data_emissao')
            ->get();
    }

    #[Computed]
    public function resumo(): array
    {
        return [
            'ativos' => Emprestimo::query()->where('status', 'aprovado')->count(),
            'pendentes' => Emprestimo::query()->where('status', 'pendente')->count(),
            'finalizados' => Emprestimo::query()->where('status', 'devolvido')->count(),
        ];
    }

    #[On('emprestimos-atualizados')]
    public function atualizarEmprestimos(): void
    {
        unset($this->emprestimosAtivos, $this->resumo);
    }

    public function isOverdue(Emprestimo $emprestimo): bool
    {
        return $emprestimo->data_devolucao?->isPast() ?? false;
    }
};
?>

<div class="min-h-screen w-full bg-[#f5f7f6] px-5 py-7 lg:px-8">
    <div class="w-full space-y-4">
        <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900">Empréstimos</h1>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <a href="{{ route('emprestimos.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-ifg-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>
                        Novo empréstimo
                    </a>
                    @can('manage-monitors')
                        <a href="{{ route('emprestimos.manage') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm font-semibold text-gray-700 transition hover:border-ifg-300 hover:bg-white">Aprovar solicitações</a>
                    @endcan
                </div>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                @foreach ([['label' => 'Ativos', 'value' => $this->resumo['ativos'], 'color' => 'text-blue-600'], ['label' => 'Pendentes', 'value' => $this->resumo['pendentes'], 'color' => 'text-amber-600'], ['label' => 'Finalizados', 'value' => $this->resumo['finalizados'], 'color' => 'text-emerald-600']] as $card)
                    <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-gray-500">{{ $card['label'] }}</p>
                        <p class="mt-1 text-2xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <div class="flex flex-col gap-4 border-b border-gray-100 p-5 sm:p-6">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Empréstimos ativos</h2>
                        <p class="mt-1 text-xs text-gray-500">Equipamentos atualmente vinculados a empréstimos aprovados.</p>
                    </div>
                    <div class="relative w-full lg:w-64">
                        <input id="loan-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Buscar..." aria-label="Buscar empréstimo" class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2 pl-9 pr-3 text-xs text-gray-700 placeholder:text-gray-400 outline-none transition focus:border-ifg-500 focus:bg-white focus:ring-2 focus:ring-ifg-500/20">
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ([['value' => 'todos', 'label' => 'Todos'], ['value' => 'no_prazo', 'label' => 'No prazo'], ['value' => 'atrasado', 'label' => 'Atrasados']] as $filtro)
                        <button type="button" wire:click="$set('statusFiltro', '{{ $filtro['value'] }}')" @class(['rounded-lg border px-3 py-1.5 text-xs font-medium transition', 'border-ifg-600 bg-ifg-600 text-white' => $statusFiltro === $filtro['value'], 'border-gray-200 bg-white text-gray-600 hover:border-ifg-300' => $statusFiltro !== $filtro['value']])>{{ $filtro['label'] }}</button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[900px] w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/60 text-left text-xs font-medium text-gray-500">
                            <th class="px-4 py-3">Responsável</th>
                            <th class="px-4 py-3">Aluno</th>
                            <th class="px-4 py-3">Equipamento</th>
                            <th class="px-4 py-3">Qtd.</th>
                            <th class="px-4 py-3">Empréstimo</th>
                            <th class="px-4 py-3">Vencimento</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->emprestimosAtivos as $emprestimo)
                            @php($atrasado = $this->isOverdue($emprestimo))
                            <tr wire:key="emprestimo-{{ $emprestimo->id }}" class="border-b border-gray-50 transition-colors hover:bg-gray-50/60">
                                <td class="px-4 py-3 text-gray-700">{{ $emprestimo->solicitante?->name ?? $emprestimo->solicitante?->nome ?? 'Não identificado' }}</td>
                                <td class="px-4 py-3"><p class="font-medium text-gray-900">{{ $emprestimo->aluno_nome }}</p><p class="text-xs text-gray-500">{{ $emprestimo->aluno_matricula }}</p></td>
                                <td class="max-w-48 truncate px-4 py-3 font-medium text-gray-900">{{ $emprestimo->item?->nome ?? 'Item removido' }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $emprestimo->quantidade }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $emprestimo->data_emissao?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-mono text-xs {{ $atrasado ? 'font-semibold text-red-600' : 'text-gray-600' }}">{{ $emprestimo->data_devolucao?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3"><span class="rounded-md px-2.5 py-1 text-xs font-medium {{ $atrasado ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-800' }}">{{ $atrasado ? 'Atrasado' : 'Ativo' }}</span></td>
                                <td class="px-4 py-3"><button type="button" wire:click="$dispatch('abrir-detalhes-emprestimo', { id: {{ $emprestimo->id }} })" class="whitespace-nowrap rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">Ver detalhes</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-12 text-center text-sm text-gray-400">Nenhum empréstimo encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <livewire:emprestimos.historico />
        </section>
    </div>

    <livewire:emprestimos.detalhes />
</div>
