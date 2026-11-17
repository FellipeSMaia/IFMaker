<div class="page-stack">
    <div class="page-stack-sm">
        <div class="page-actions">
            <div class="filter-group">
                @foreach ([['value' => 'todos', 'label' => 'Todos'], ['value' => 'no_prazo', 'label' => 'No prazo'], ['value' => 'atrasado', 'label' => 'Atrasados']] as $filtro)
                    <button
                        type="button"
                        wire:click="$set('statusFiltro', '{{ $filtro['value'] }}')"
                        wire:key="filtro-emprestimo-{{ $filtro['value'] }}"
                        @class(['filter-button', 'is-active' => $statusFiltro === $filtro['value']])
                    >{{ $filtro['label'] }}</button>
                @endforeach
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <label class="app-search">
                    <span class="sr-only">Buscar empréstimo</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input id="loan-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Buscar..." class="app-search-input">
                </label>
                @can('manage-monitors')
                    <a href="{{ route('emprestimos.manage') }}" class="secondary-button">Aprovar solicitações</a>
                @endcan
                <a href="{{ route('emprestimos.create') }}" class="primary-button">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Novo Empréstimo
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ([
                ['label' => 'Ativos', 'value' => $this->resumo['ativos'], 'color' => 'bg-blue-100 text-blue-600', 'icon' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
                ['label' => 'Pendentes', 'value' => $this->resumo['pendentes'], 'color' => 'bg-amber-100 text-amber-700', 'icon' => 'M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ['label' => 'Finalizados', 'value' => $this->resumo['finalizados'], 'color' => 'bg-emerald-100 text-emerald-700', 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ] as $card)
                <article class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $card['color'] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="mb-1 text-xs font-medium text-gray-500">{{ $card['label'] }}</div>
                        <div class="text-2xl font-bold leading-none text-gray-900">{{ $card['value'] }}</div>
                    </div>
                </article>
            @endforeach
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        @if ($this->solicitacoesPendentes->isNotEmpty())
            <div class="data-table-card">
                <div class="border-b border-gray-100 px-4 py-3">
                    <h2 class="text-sm font-semibold text-gray-900">Solicitações pendentes ({{ $this->solicitacoesPendentes->count() }})</h2>
                    <p class="mt-0.5 text-xs text-gray-500">Itens aguardando aprovação. Evite cadastrar um novo empréstimo para eles.</p>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Item</th><th>Aluno</th><th>Qtd.</th><th>Solicitante</th><th>Data</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($this->solicitacoesPendentes as $pendente)
                            <tr wire:key="pendente-{{ $pendente->id }}">
                                <td class="font-medium text-gray-900">{{ $pendente->item?->nome ?? 'Item não identificado' }}</td>
                                <td>{{ $pendente->aluno_nome }} <span class="font-mono text-xs text-gray-500">({{ $pendente->aluno_matricula }})</span></td>
                                <td>{{ $pendente->quantidade }}</td>
                                <td>{{ $pendente->solicitante?->nome ?? $pendente->solicitante?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap font-mono text-xs">{{ $pendente->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (! $alertaDispensado && $this->alertaEmprestimo)
            <div
                x-data="{ show: true }"
                x-show="show"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="flex items-center justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 shadow-sm"
                role="alert"
            >
                <div class="flex items-start gap-3 min-w-0">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700 mt-0.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-amber-900">{{ $this->alertaEmprestimo['titulo'] }}</p>
                        <p class="mt-0.5 text-xs text-amber-800 break-words">{{ $this->alertaEmprestimo['mensagem'] }}</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    @can('manage-monitors')
                        <a
                            href="{{ route('emprestimos.manage') }}"
                            class="rounded-lg bg-amber-200/70 px-3 py-1.5 text-xs font-semibold text-amber-900 transition hover:bg-amber-300 whitespace-nowrap"
                        >
                            Ver solicitações
                        </a>
                    @endcan
                    <button
                        type="button"
                        wire:click="dispensarAlerta"
                        @click="show = false"
                        class="rounded-lg p-1.5 text-amber-600 transition hover:bg-amber-200/60 hover:text-amber-900"
                        title="Fechar alerta da tela principal"
                        aria-label="Fechar alerta da tela principal"
                    >
                        <span class="sr-only">Fechar</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <div class="data-table-card">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="card-title">Empréstimos ativos</h2>
                <p class="card-subtitle mt-0.5">Equipamentos atualmente vinculados a empréstimos aprovados.</p>
            </div>
            <table class="data-table min-w-[900px]">
                <thead>
                    <tr>
                        <th>Responsável</th>
                        <th>Aluno</th>
                        <th>Equipamento</th>
                        <th class="!text-center">Qtd.</th>
                        <th>Empréstimo</th>
                        <th>Vencimento</th>
                        <th>Status</th>
                        <th class="!text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->emprestimosAtivos as $emprestimo)
                        @php($atrasado = $this->isOverdue($emprestimo))
                        <tr wire:key="emprestimo-{{ $emprestimo->id }}">
                            <td class="!text-gray-700">{{ $emprestimo->solicitante?->name ?? $emprestimo->solicitante?->nome ?? 'Não identificado' }}</td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $emprestimo->aluno_nome }}</div>
                                <div class="font-mono text-xs text-gray-500">{{ $emprestimo->aluno_matricula }}</div>
                            </td>
                            <td class="max-w-48 truncate font-medium !text-gray-900">{{ $emprestimo->item?->nome ?? 'Item removido' }}</td>
                            <td class="text-center font-mono text-xs">{{ $emprestimo->quantidade }}</td>
                            <td class="whitespace-nowrap font-mono text-xs">{{ $emprestimo->data_emissao?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap font-mono text-xs {{ $atrasado ? 'font-semibold !text-red-600' : '' }}">{{ $emprestimo->data_devolucao?->format('d/m/Y') ?? '-' }}</td>
                            <td><span class="status-badge {{ $atrasado ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-800' }}">{{ $atrasado ? 'Atrasado' : 'Ativo' }}</span></td>
                            <td class="text-right">
                                <button type="button" wire:click="$dispatch('abrir-detalhes-emprestimo', { id: {{ $emprestimo->id }} })" class="secondary-button whitespace-nowrap px-3 py-1 text-xs">Ver detalhes</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($this->emprestimosAtivos->isEmpty())
                <div class="empty-state">Nenhum empréstimo encontrado.</div>
            @endif
        </div>
    </div>

</div>
