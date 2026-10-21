<?php

use App\Models\Emprestimo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    #[Computed]
    public function emprestimos(): Collection
    {
        return Emprestimo::query()
            ->with('item')
            ->where('status', 'pendente')
            ->latest()
            ->get();
    }

    public function mount(): void
    {
        Gate::authorize('manage-monitors');
    }

    public function approve(int $id): void
    {
        Gate::authorize('manage-monitors');
        $this->resetValidation('estoque');

        $approved = DB::transaction(function () use ($id): bool {
            $emprestimo = Emprestimo::query()->lockForUpdate()->findOrFail($id);

            if ($emprestimo->status !== 'pendente') {
                return false;
            }

            $item = $emprestimo->item()->lockForUpdate()->firstOrFail();

            if ($emprestimo->quantidade >= $item->quantidade) {
                $this->addError('estoque', "O item {$item->nome} não possui estoque suficiente para aprovação.");
                return false;
            }

            $item->decrement('quantidade', $emprestimo->quantidade);
            $emprestimo->update(['status' => 'aprovado']);

            return true;
        });

        if ($approved) {
            session()->flash('success', 'Empréstimo aprovado com sucesso.');
        }
    }

    public function deny(int $id): void
    {
        Gate::authorize('manage-monitors');

        $denied = Emprestimo::query()
            ->whereKey($id)
            ->where('status', 'pendente')
            ->update(['status' => 'negado']) > 0;

        if ($denied) {
            session()->flash('success', 'Empréstimo negado.');
        }
    }

};
?>

<div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full">
        <div class="mb-6 flex flex-col gap-4 border-b bg-green-800 p-6 text-white sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-bold">Solicitações pendentes</h1>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('emprestimos') }}" class="inline-flex items-center bg-slate-50 justify-center rounded-full px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">Voltar</a>
                <a href="{{ route('emprestimos.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">Novo empréstimo</a>
            </div> 
            
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif
        @error('estoque')
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $message }}</div>
        @enderror

        <div class="overflow-hidden border-y border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-[0.18em] text-slate-500">
                        <tr><th class="px-5 py-4 font-medium">Aluno</th><th class="px-5 py-4 font-medium">Item</th><th class="px-5 py-4 font-medium">Quantidade</th><th class="px-5 py-4 font-medium">Motivo</th><th class="px-5 py-4 font-medium">Ações</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($this->emprestimos as $emprestimo)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $emprestimo->aluno_nome }}</p><p class="text-slate-500">{{ $emprestimo->aluno_matricula }}</p></td>
                                <td class="px-5 py-4"><p class="font-medium text-slate-900">{{ $emprestimo->item->nome }}</p><p class="text-slate-500">{{ $emprestimo->item->patrimonio ?? 'Sem patrimônio' }}</p></td>
                                <td class="px-5 py-4 text-slate-600">{{ $emprestimo->quantidade }}</td>
                                <td class="max-w-xs px-5 py-4 text-slate-600">{{ $emprestimo->motivo }}</td>
                                <td class="px-5 py-4"><div class="flex flex-wrap gap-2"><button type="button" wire:click="approve({{ $emprestimo->id }})" class="rounded-full bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Aprovar</button><button type="button" wire:click="deny({{ $emprestimo->id }})" wire:confirm="Deseja negar este empréstimo?" class="rounded-full bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">Negar</button></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Nenhuma solicitação pendente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>