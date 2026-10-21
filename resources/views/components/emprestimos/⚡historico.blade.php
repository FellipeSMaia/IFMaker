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

<section class="border-t border-emerald-100/80 px-6 py-6 sm:px-8">
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><h2 class="text-lg font-semibold text-emerald-950">Histórico de empréstimos</h2><p class="mt-1 text-sm text-emerald-700/70">Empréstimos finalizados, cancelados ou negados.</p></div>@can('manage-monitors')<button type="button" wire:click="limparHistorico" wire:confirm="Deseja realmente limpar todo o histórico de empréstimos? Esta ação não pode ser desfeita." class="inline-flex items-center justify-center rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Limpar histórico</button>@endcan</div>
    @if (session('success'))
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    <div class="overflow-hidden rounded-2xl border border-emerald-200/60 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-emerald-200/60 text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.18em] text-emerald-700"><tr><th class="px-5 py-4 font-medium">Responsável</th><th class="px-5 py-4 font-medium">Aluno</th><th class="px-5 py-4 font-medium">Item</th><th class="px-5 py-4 font-medium">Devolução</th><th class="px-5 py-4 font-medium">Status</th><th class="px-5 py-4 font-medium">Observações</th></tr></thead>
                <tbody class="divide-y divide-emerald-100/60 bg-white">
                    @forelse ($this->historico as $emprestimo)
                        <tr wire:key="historico-emprestimo-{{ $emprestimo->id }}" class="hover:bg-emerald-100/30">
                            <td class="px-5 py-4 text-emerald-800">{{ $emprestimo->solicitante?->name ?? $emprestimo->solicitante?->nome ?? 'Não identificado' }}</td>
                            <td class="px-5 py-4 text-emerald-800">{{ $emprestimo->aluno_nome }}</td>
                            <td class="px-5 py-4 text-emerald-800">{{ $emprestimo->item->nome }}</td>
                            <td class="px-5 py-4 text-emerald-800">{{ $emprestimo->quantidade_devolvida ?? '-' }} de {{ $emprestimo->quantidade }}<br><span class="text-xs text-red-600">Perdida: {{ $emprestimo->quantidade_perdida ?? 0 }}</span></td>
                            <td class="px-5 py-4"><span @class(['inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset', 'bg-emerald-100 text-emerald-700 ring-emerald-600/20' => $emprestimo->status === 'devolvido', 'bg-red-50 text-red-700 ring-red-600/20' => in_array($emprestimo->status, ['cancelado', 'negado'], true)])>{{ $emprestimo->status === 'devolvido' ? 'Devolvido - '.match ($emprestimo->tipo_devolucao) { 'perda' => 'perda/avaria', 'troca' => 'troca', default => 'total' } : ucfirst($emprestimo->status) }}</span></td>
                            <td class="max-w-xs px-5 py-4 text-emerald-700">{{ $emprestimo->observacoes_devolucao ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-emerald-600">Nenhum registro no histórico.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
