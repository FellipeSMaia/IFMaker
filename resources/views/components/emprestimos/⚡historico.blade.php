<?php

use App\Models\Emprestimo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    #[On('emprestimos-atualizados')]
    public function atualizar(): void
    {
        unset($this->historico);
    }

    public function limparHistorico(): void
    {
        Gate::authorize('manage-monitors');

        $removidos = DB::transaction(fn (): int => Emprestimo::query()
            ->whereIn('status', ['devolvido', 'cancelado', 'negado'])
            ->delete());

        unset($this->historico);
        $this->dispatch('emprestimos-atualizados');

        if ($removidos > 0) {
            session()->flash('success', 'Histórico de empréstimos limpo com sucesso.');
        }
    }

    #[Computed]
    public function historico(): Collection
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->whereIn('status', ['devolvido', 'cancelado', 'negado'])
            ->latest('updated_at')
            ->get();
    }
};
?>

<div>
    <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="card-title">Histórico de empréstimos</h2>
            <p class="card-subtitle mt-0.5">Empréstimos finalizados, cancelados ou negados.</p>
        </div>
        @can('manage-monitors')
            <button
                type="button"
                wire:click="limparHistorico"
                wire:confirm="Deseja realmente limpar todo o histórico de empréstimos? Esta ação não pode ser desfeita."
                class="inline-flex shrink-0 items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3.5 py-1.5 text-sm font-medium text-red-700 transition-colors hover:bg-red-100"
            >Limpar histórico</button>
        @endcan
    </div>

    @if (session('success'))
        <div class="mx-5 mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="data-table min-w-[900px]">
            <thead>
                <tr>
                    <th>Responsável</th>
                    <th>Aluno</th>
                    <th>Item</th>
                    <th>Devolução</th>
                    <th>Status</th>
                    <th>Observações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($this->historico as $emprestimo)
                    <tr wire:key="historico-emprestimo-{{ $emprestimo->id }}">
                        <td class="!text-gray-700">{{ $emprestimo->solicitante?->name ?? $emprestimo->solicitante?->nome ?? 'Não identificado' }}</td>
                        <td class="font-medium !text-gray-900">{{ $emprestimo->aluno_nome }}</td>
                        <td>{{ $emprestimo->item->nome }}</td>
                        <td class="whitespace-nowrap">
                            <div class="font-mono text-xs">{{ $emprestimo->quantidade_devolvida ?? '-' }} de {{ $emprestimo->quantidade }}</div>
                            <div class="mt-0.5 text-xs text-red-600">Perdida: {{ $emprestimo->quantidade_perdida ?? 0 }}</div>
                        </td>
                        <td>
                            <span @class([
                                'status-badge',
                                'bg-emerald-100 text-emerald-800' => $emprestimo->status === 'devolvido',
                                'bg-red-100 text-red-700' => in_array($emprestimo->status, ['cancelado', 'negado'], true),
                            ])>{{ $emprestimo->status === 'devolvido' ? 'Devolvido - '.match ($emprestimo->tipo_devolucao) { 'perda' => 'perda/avaria', 'troca' => 'troca', default => 'total' } : ucfirst($emprestimo->status) }}</span>
                        </td>
                        <td class="max-w-xs text-xs">{{ $emprestimo->observacoes_devolucao ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($this->historico->isEmpty())
        <div class="empty-state">Nenhum registro no histórico.</div>
    @endif
</div>
