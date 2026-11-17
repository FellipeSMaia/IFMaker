<div class="page-stack-sm">
    @use('App\Models\NotaFiscal')
    <div class="page-actions">
        <div class="filter-group">
            <button type="button" wire:click="$set('statusFiltro', 'todas')" @class(['filter-button', 'is-active' => $statusFiltro === 'todas'])>Todas: {{ NotaFiscal::count() }}</button>
            <button type="button" wire:click="$set('statusFiltro', 'ativa')" @class(['filter-button', 'is-active' => $statusFiltro === 'ativa'])>Ativas: {{ NotaFiscal::where('status', 'ativa')->count() }}</button>
            <button type="button" wire:click="$set('statusFiltro', 'arquivada')" @class(['filter-button', 'is-active' => $statusFiltro === 'arquivada'])>Arquivadas: {{ NotaFiscal::where('status', 'arquivada')->count() }}</button>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <label class="relative">
                <span class="sr-only">Buscar notas fiscais</span>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input wire:model.live="search" type="search" placeholder="Buscar nota fiscal..." class="app-search-input w-full sm:w-80">
            </label>
            @can('manage-monitors')
                <button type="button" wire:click="abrirCadastro" class="primary-button">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Nova nota fiscal
                </button>
            @endcan
        </div>
    </div>

    @if (session('success')) <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('error') }}</div> @endif
    @if ($this->notificacoes()->isNotEmpty())
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="flex items-center justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"
            role="alert"
        >
            <div>
                <strong class="font-semibold">Alertas de notas fiscais:</strong> {{ $this->notificacoes()->first()->mensagem }}
            </div>
            <button
                type="button"
                @click="show = false"
                class="rounded-lg p-1 text-amber-600 transition hover:bg-amber-200/60 hover:text-amber-900"
                title="Fechar alerta"
                aria-label="Fechar alerta"
            >
                <span class="sr-only">Fechar</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div class="data-table-card">
        @if ($this->notas()->isEmpty())
            <div class="empty-state">Nenhuma nota fiscal encontrada.</div>
        @else
            <table class="data-table">
                <thead>
                    <tr><th>Nota</th><th>Fornecedor</th><th>Emissão</th><th>Valor</th><th>Expiração</th><th>Status</th><th>Itens</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    @foreach ($this->notas() as $nota)
                        <tr wire:key="nota-{{ $nota->id }}" @class(['opacity-75' => $nota->status === 'arquivada'])>
                            <td class="max-w-[14rem]">
                                <div class="truncate font-medium text-gray-900" title="{{ $nota->numero ?: '#'.$nota->id }}">{{ $nota->numero ?: '#'.$nota->id }}</div>
                                <div class="mt-0.5 max-w-[14rem] break-all font-mono text-xs text-gray-500" title="{{ $nota->chave_acesso ?: 'Cadastro manual' }}">{{ $nota->chave_acesso ?: 'Cadastro manual' }}</div>
                            </td>
                            <td class="max-w-[14rem]"><div class="truncate" title="{{ $nota->fornecedor }}">{{ $nota->fornecedor }}</div></td>
                            <td class="whitespace-nowrap font-mono text-xs">{{ $nota->data_emissao->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap font-mono text-xs text-gray-900">R$ {{ number_format((float) $nota->valor, 2, ',', '.') }}</td>
                            <td class="whitespace-nowrap"><span @class(['status-badge font-mono', 'bg-red-100 text-red-700' => $nota->data_expiracao->isPast(), 'bg-amber-100 text-amber-800' => $nota->proximaDoVencimento(), 'bg-emerald-100 text-emerald-800' => ! $nota->data_expiracao->isPast() && ! $nota->proximaDoVencimento()])>{{ $nota->data_expiracao->format('d/m/Y') }}</span></td>
                            <td class="whitespace-nowrap"><span @class(['status-badge', 'bg-emerald-100 text-emerald-800' => $nota->status === 'ativa', 'bg-gray-100 text-gray-700' => $nota->status === 'arquivada'])>{{ $nota->status === 'ativa' ? 'Ativa' : 'Arquivada' }}</span></td>
                            <td class="max-w-[12rem] text-xs"><div class="truncate" title="{{ $nota->itens->pluck('nome')->join(', ') }}">{{ $nota->itens->count() ? $nota->itens->pluck('nome')->join(', ') : 'Nenhum' }}</div></td>
                            <td><div class="flex items-center justify-start gap-2">@can('manage-monitors')<a href="{{ route('notas.show', $nota) }}" class="text-xs font-semibold text-ifg-700 transition-colors hover:text-ifg-600">Visualizar</a>@else<button type="button" wire:click="abrirVisualizacao({{ $nota->id }})" class="text-xs font-semibold text-ifg-700 transition-colors hover:text-ifg-600">Visualizar</button>@endcan</div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-gray-950/40 px-4 py-8">
            <div class="w-full max-w-4xl rounded-xl border border-gray-200 bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 class="card-title">{{ $editingId ? 'Editar nota fiscal' : 'Nova nota fiscal' }}</h2>
                    <button type="button" wire:click="fecharModais" class="app-icon-button" aria-label="Fechar"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </div>
                <form wire:submit="salvar" class="space-y-5 p-6">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div><label class="form-label">Número da nota</label><input wire:model="numero" class="form-input"></div>
                        <div><label class="form-label">Chave de acesso (44 dígitos)</label><input wire:model="chave_acesso" maxlength="44" class="form-input font-mono">@error('chave_acesso')<p class="form-error">{{ $message }}</p>@enderror</div>
                        <div><label class="form-label">Fornecedor *</label><input wire:model="fornecedor" class="form-input">@error('fornecedor')<p class="form-error">{{ $message }}</p>@enderror</div>
                        <div><label class="form-label">Valor *</label><input wire:model="valor" type="number" step="0.01" min="0" class="form-input"></div>
                        <div><label class="form-label">Data de emissão *</label><input wire:model="data_emissao" type="date" class="form-input"></div>
                        <div><label class="form-label">Status</label><select wire:model="status" class="form-input"><option value="ativa">Ativa</option><option value="arquivada">Arquivada</option></select></div>
                        <div class="md:col-span-2"><label class="form-label">Arquivo ou imagem (JPG, PNG ou PDF)</label><input wire:model="arquivo" type="file" accept=".jpg,.jpeg,.png,.pdf" class="block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-600 file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">@error('arquivo')<p class="form-error">{{ $message }}</p>@enderror</div>
                        <div class="md:col-span-2">
                            <label class="form-label">Itens do inventário vinculados</label>
                            <div class="grid max-h-40 gap-2 overflow-y-auto rounded-lg border border-gray-200 p-3 sm:grid-cols-2">
                                @foreach ($this->itensDisponiveis() as $item)
                                    @php($desativadoNota = $item->quantidade <= 0 && ! in_array((string) $item->id, $itemIds, true))
                                    <label @class(['flex items-center gap-2 text-sm', 'cursor-not-allowed opacity-50 text-gray-400' => $desativadoNota, 'text-gray-700' => ! $desativadoNota])>
                                        <input type="checkbox" wire:model="itemIds" value="{{ $item->id }}" @disabled($desativadoNota) class="rounded border-gray-300 text-ifg-600 focus:ring-ifg-500 disabled:cursor-not-allowed disabled:opacity-50">
                                        {{ $item->nome }} <span class="font-mono text-xs text-gray-400">{{ $item->patrimonio }}{{ $item->quantidade <= 0 ? ' (0 em estoque)' : '' }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="md:col-span-2"><label class="form-label">Observações</label><textarea wire:model="observacoes" rows="3" class="form-input"></textarea></div>
                    </div>
                    <div class="form-actions">
                        <button type="button" wire:click="fecharModais" class="secondary-button py-2">Cancelar</button>
                        <button class="primary-button py-2">Salvar nota fiscal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showHistory)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/40 px-4">
            <div class="w-full max-w-2xl rounded-xl border border-gray-200 bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 class="card-title">Histórico da nota fiscal</h2>
                    <button type="button" wire:click="fecharModais" class="app-icon-button" aria-label="Fechar"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </div>
                <div class="max-h-96 divide-y divide-gray-100 overflow-y-auto px-6">
                    @forelse ($this->historicoAtual() as $registro)
                        <div class="py-4"><p class="text-sm font-semibold text-gray-900">Nota {{ $registro->acao }}</p><p class="mt-1 text-xs text-gray-500">{{ $registro->created_at->format('d/m/Y H:i') }} · {{ data_get($registro->dados, 'fornecedor') }}</p></div>
                    @empty
                        <p class="empty-state">Nenhum registro de auditoria.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    @if ($viewingId && $this->notaVisualizada())
        @php($notaVisualizada = $this->notaVisualizada())
        @php($arquivoUrl = route('notas.arquivo', $notaVisualizada))
        @php($extensao = strtolower(pathinfo($notaVisualizada->caminho_arquivo, PATHINFO_EXTENSION)))
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 px-4 py-6">
            <div class="flex max-h-full w-full max-w-5xl flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-4">
                    <div class="min-w-0"><h2 class="truncate card-title">{{ $notaVisualizada->numero ?: 'Nota fiscal #'.$notaVisualizada->id }}</h2><p class="truncate text-xs text-gray-500">{{ $notaVisualizada->fornecedor }}</p></div>
                    <div class="flex shrink-0 items-center gap-3"><a href="{{ $arquivoUrl }}" target="_blank" rel="noopener" class="card-link">Abrir em nova aba</a><button type="button" wire:click="fecharModais" class="app-icon-button" aria-label="Fechar"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
                </div>
                <div class="min-h-[20rem] overflow-auto bg-gray-50 p-4">
                    @if ($extensao === 'pdf')
                        <iframe src="{{ $arquivoUrl }}" title="Nota fiscal em PDF" class="h-[65vh] min-h-[28rem] w-full rounded-lg bg-white"></iframe>
                    @else
                        <img src="{{ $arquivoUrl }}" alt="Arquivo da nota fiscal {{ $notaVisualizada->numero ?: $notaVisualizada->id }}" class="mx-auto max-h-[65vh] max-w-full object-contain">
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
