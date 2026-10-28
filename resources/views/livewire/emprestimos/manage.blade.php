<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-sm font-semibold text-gray-900">Solicitações pendentes</h2>
            <p class="mt-0.5 text-xs text-gray-500">Aprove ou negue os empréstimos solicitados pelos monitores.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('emprestimos') }}" class="secondary-button">Voltar</a>
            <a href="{{ route('emprestimos.create') }}" class="primary-button">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Novo Empréstimo
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @error('estoque')
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $message }}</div>
    @enderror

    <div class="data-table-card">
        <table class="data-table min-w-[800px]">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Item</th>
                    <th class="!text-center">Quantidade</th>
                    <th>Motivo</th>
                    <th class="!text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($this->emprestimos as $emprestimo)
                    <tr wire:key="solicitacao-{{ $emprestimo->id }}">
                        <td>
                            <div class="font-medium text-gray-900">{{ $emprestimo->aluno_nome }}</div>
                            <div class="font-mono text-xs text-gray-500">{{ $emprestimo->aluno_matricula }}</div>
                        </td>
                        <td>
                            <div class="font-medium text-gray-900">{{ $emprestimo->item->nome }}</div>
                            <div class="font-mono text-xs text-gray-500">{{ $emprestimo->item->patrimonio ?? 'Sem patrimônio' }}</div>
                        </td>
                        <td class="text-center font-mono">{{ $emprestimo->quantidade }}</td>
                        <td class="max-w-xs text-xs">{{ $emprestimo->motivo }}</td>
                        <td>
                            <div class="flex flex-wrap justify-end gap-2">
                                <button type="button" wire:click="approve({{ $emprestimo->id }})" class="primary-button px-3 py-1 text-xs">Aprovar</button>
                                <button
                                    type="button"
                                    x-data
                                    @click="$dispatch('open-modal', {
                                        title: 'Negar Empréstimo',
                                        message: 'Deseja realmente negar esta solicitação de empréstimo?',
                                        type: 'warning',
                                        confirmText: 'Sim, negar',
                                        cancelText: 'Cancelar',
                                        onConfirm: () => $wire.deny({{ $emprestimo->id }})
                                    })"
                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-1 text-xs font-medium text-red-700 transition-colors hover:bg-red-100"
                                >
                                    Negar
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($this->emprestimos->isEmpty())
            <div class="empty-state">Nenhuma solicitação pendente.</div>
        @endif
    </div>
</div>
