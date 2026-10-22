<?php

use App\Models\Item;
use App\Models\NotaFiscal;
use App\Models\NotaFiscalHistorico;
use App\Models\NotificacaoSistema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component
{
    use WithFileUploads;

    public string $search = '';
    public string $statusFiltro = 'todas';
    public bool $showForm = false;
    public bool $showHistory = false;
    public ?int $editingId = null;
    public ?int $historyId = null;
    public ?int $viewingId = null;
    public string $numero = '';
    public string $chave_acesso = '';
    public string $fornecedor = '';
    public string $valor = '';
    public string $data_emissao = '';
    public string $observacoes = '';
    public string $status = 'ativa';
    public array $itemIds = [];
    public $arquivo;

    public function mount(): void
    {
        abort_unless(auth('web')->check() || auth('monitor')->check(), 403);
        $this->data_emissao = now()->format('Y-m-d');
    }

    protected function authorizeAdmin(): void
    {
        Gate::authorize('manage-monitors');
    }

    public function abrirCadastro(): void
    {
        $this->authorizeAdmin();
        $this->resetForm();
        $this->showForm = true;
    }

    public function editar(int $id): void
    {
        $this->authorizeAdmin();
        $nota = NotaFiscal::findOrFail($id);
        $this->editingId = $nota->id;
        $this->numero = (string) ($nota->numero ?? '');
        $this->chave_acesso = (string) ($nota->chave_acesso ?? '');
        $this->fornecedor = $nota->fornecedor;
        $this->valor = (string) $nota->valor;
        $this->data_emissao = $nota->data_emissao->format('Y-m-d');
        $this->observacoes = (string) ($nota->observacoes ?? '');
        $this->status = $nota->status;
        $this->itemIds = $nota->itens()->pluck('itens.id')->map(fn ($id) => (string) $id)->all();
        $this->arquivo = null;
        $this->showForm = true;
    }

    public function salvar(): void
    {
        $this->authorizeAdmin();
        $this->validate([
            'numero' => 'nullable|string|max:255',
            'chave_acesso' => ['nullable', 'string', 'size:44', Rule::unique('notas_fiscais', 'chave_acesso')->ignore($this->editingId)],
            'fornecedor' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'data_emissao' => 'required|date',
            'observacoes' => 'nullable|string|max:5000',
            'status' => 'required|in:ativa,arquivada',
            'itemIds' => 'array',
            'itemIds.*' => 'integer|exists:itens,id',
            'arquivo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $nota = $this->editingId ? NotaFiscal::findOrFail($this->editingId) : new NotaFiscal();
        $nota->fill([
            'numero' => $this->numero ?: null,
            'chave_acesso' => $this->chave_acesso ?: null,
            'fornecedor' => $this->fornecedor,
            'valor' => $this->valor,
            'data_emissao' => $this->data_emissao,
            'data_expiracao' => Carbon::parse($this->data_emissao)->addYears(5)->toDateString(),
            'status' => $this->status,
            'observacoes' => $this->observacoes ?: null,
        ]);

        if ($this->arquivo) {
            if ($nota->caminho_arquivo) {
                Storage::disk('public')->delete($nota->caminho_arquivo);
            }
            $nota->caminho_arquivo = $this->arquivo->store('notas-fiscais', 'public');
        }

        $acao = $nota->exists ? 'alterada' : 'adicionada';
        $nota->save();
        $nota->itens()->sync($this->itemIds);
        $this->registrarHistorico($nota, $acao);

        $this->verificarVencimento($nota);
        session()->flash('success', "Nota fiscal {$acao} com sucesso.");
        $this->showForm = false;
        $this->resetForm();
    }

    public function arquivar(int $id): void
    {
        $this->authorizeAdmin();
        $nota = NotaFiscal::findOrFail($id);
        $nota->update(['status' => 'arquivada']);
        $this->registrarHistorico($nota, 'arquivada');
        session()->flash('success', 'Nota fiscal arquivada com sucesso.');
    }

    public function abrirHistorico(int $id): void
    {
        $this->authorizeAdmin();
        $this->historyId = $id;
        $this->showHistory = true;
    }

    public function abrirVisualizacao(int $id): void
    {
        $this->authorizeAdmin();
        $nota = NotaFiscal::findOrFail($id);

        if (! $nota->caminho_arquivo) {
            session()->flash('error', 'Esta nota fiscal não possui arquivo anexado.');
            return;
        }

        $this->viewingId = $nota->id;
    }

    public function fecharModais(): void
    {
        $this->showForm = false;
        $this->showHistory = false;
        $this->viewingId = null;
    }

    public function notas()
    {
        $query = NotaFiscal::with('itens')->latest('data_emissao');
        if (trim($this->search) !== '') {
            $termo = trim($this->search);
            $query->where(fn ($q) => $q->where('numero', 'like', "%{$termo}%")
                ->orWhere('fornecedor', 'like', "%{$termo}%")
                ->orWhere('chave_acesso', 'like', "%{$termo}%"));
        }
        if ($this->statusFiltro !== 'todas') {
            $query->where('status', $this->statusFiltro);
        }
        return $query->get();
    }

    public function itensDisponiveis()
    {
        return Item::query()->orderBy('nome')->get();
    }

    public function historicoAtual()
    {
        return $this->historyId ? NotaFiscalHistorico::where('nota_fiscal_id', $this->historyId)->latest()->get() : collect();
    }

    public function notaVisualizada(): ?NotaFiscal
    {
        return $this->viewingId ? NotaFiscal::find($this->viewingId) : null;
    }

    public function notificacoes()
    {
        return NotificacaoSistema::where('user_id', auth()->id())->latest()->limit(5)->get();
    }

    protected function registrarHistorico(NotaFiscal $nota, string $acao): void
    {
        NotaFiscalHistorico::create([
            'nota_fiscal_id' => $nota->id,
            'user_id' => auth()->id(),
            'acao' => $acao,
            'dados' => ['numero' => $nota->numero, 'fornecedor' => $nota->fornecedor, 'status' => $nota->status],
        ]);
    }

    protected function verificarVencimento(NotaFiscal $nota): void
    {
        if ($nota->proximaDoVencimento() && ! NotificacaoSistema::where('user_id', auth()->id())
            ->where('titulo', 'Nota fiscal próxima do vencimento')
            ->where('mensagem', 'like', "%#{$nota->id}%")
            ->exists()) {
            NotificacaoSistema::create([
                'user_id' => auth()->id(),
                'tipo' => 'warning',
                'titulo' => 'Nota fiscal próxima do vencimento',
                'mensagem' => "A Nota Fiscal #{$nota->id} vence em {$nota->data_expiracao->format('d/m/Y')}.",
            ]);
        }
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'numero', 'chave_acesso', 'fornecedor', 'valor', 'observacoes', 'itemIds', 'arquivo']);
        $this->status = 'ativa';
        $this->data_emissao = now()->format('Y-m-d');
        $this->resetValidation();
    }
};
?>

<div class="page-stack-sm">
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
                <input wire:model.live="search" type="search" placeholder="Buscar por número, fornecedor ou chave" class="app-search-input w-80">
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
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"><strong class="font-semibold">Alertas recentes:</strong> {{ $this->notificacoes()->first()->mensagem }}</div>
    @endif

    <div class="data-table-card">
        @if ($this->notas()->isEmpty())
            <div class="empty-state">Nenhuma nota fiscal encontrada.</div>
        @else
            <table class="data-table">
                <thead>
                    <tr><th>Nota</th><th>Fornecedor</th><th>Emissão</th><th>Valor</th><th>Expiração</th><th>Status</th><th>Itens</th><th class="text-right">Ações</th></tr>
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
                            <td class="text-right">@can('manage-monitors')<a href="{{ route('notas.show', $nota) }}" class="text-xs font-semibold text-ifg-700 transition-colors hover:text-ifg-600">Visualizar</a>@endcan</td>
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
                                    <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" wire:model="itemIds" value="{{ $item->id }}" class="rounded border-gray-300 text-ifg-600 focus:ring-ifg-500">{{ $item->nome }} <span class="font-mono text-xs text-gray-400">{{ $item->patrimonio }}</span></label>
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
