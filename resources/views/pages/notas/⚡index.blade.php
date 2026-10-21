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

<div class="min-h-screen w-full bg-[#f5f7f6] px-5 py-7 lg:px-8">
    <div class="w-full space-y-6">
        <div class="border-b border-gray-200 bg-white px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
    
                    <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900">Notas fiscais</h1></div>
                @can('manage-monitors')<button wire:click="abrirCadastro" class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-ifg-700"><span class="text-lg leading-none">+</span> Nova nota fiscal</button>@endcan
            </div>
            <div class="mt-5 flex flex-wrap gap-2">
                <button wire:click="$set('statusFiltro', 'todas')" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-semibold text-gray-700">Todas: {{ NotaFiscal::count() }}</button>
                <button wire:click="$set('statusFiltro', 'ativa')" class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800">Ativas: {{ NotaFiscal::where('status', 'ativa')->count() }}</button>
                <button wire:click="$set('statusFiltro', 'arquivada')" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700">Arquivadas: {{ NotaFiscal::where('status', 'arquivada')->count() }}</button>
                <input wire:model.live="search" type="search" placeholder="Buscar por número, fornecedor ou chave" class="min-w-64 flex-1 rounded-lg border-gray-200 px-3 py-2 text-xs focus:border-ifg-500 focus:ring-ifg-500">
            </div>
        </div>

        @if (session('success')) <div class="border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('error') }}</div> @endif
        @if ($this->notificacoes()->isNotEmpty())
            <div class="border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"><strong>Alertas recentes:</strong> {{ $this->notificacoes()->first()->mensagem }}</div>
        @endif

        <div class="overflow-hidden border-y border-gray-200 bg-white">
            @if ($this->notas()->isEmpty()) <div class="px-5 py-10 text-center text-sm text-slate-500">Nenhuma nota fiscal encontrada.</div>
            @else <div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-100 text-left text-sm"><thead class="bg-gray-50 text-xs uppercase tracking-[0.16em] text-gray-500"><tr><th class="px-4 py-3 font-medium">Nota</th><th class="px-4 py-3 font-medium">Fornecedor</th><th class="px-4 py-3 font-medium">Emissão</th><th class="px-4 py-3 font-medium">Valor</th><th class="px-4 py-3 font-medium">Expiração</th><th class="px-4 py-3 font-medium">Status</th><th class="px-4 py-3 font-medium">Itens</th><th class="px-4 py-3 font-medium">Ações</th></tr></thead><tbody class="divide-y divide-gray-50">
                    @foreach ($this->notas() as $nota)
                        <tr wire:key="nota-{{ $nota->id }}" @class(['bg-slate-50/70 hover:bg-slate-100' => $nota->status === 'arquivada', 'hover:bg-gray-50' => $nota->status === 'ativa'])>
                            <td class="max-w-[14rem] px-4 py-3 font-medium text-gray-900">
                                <div class="truncate" title="{{ $nota->numero ?: '#'.$nota->id }}">{{ $nota->numero ?: '#'.$nota->id }}</div>
                                <div class="max-w-[14rem] break-all text-xs font-normal text-gray-500" title="{{ $nota->chave_acesso ?: 'Cadastro manual' }}">{{ $nota->chave_acesso ?: 'Cadastro manual' }}</div>
                            </td>
                            <td class="max-w-[14rem] px-4 py-3"><div class="truncate" title="{{ $nota->fornecedor }}">{{ $nota->fornecedor }}</div></td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $nota->data_emissao->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-4 py-3">R$ {{ number_format((float) $nota->valor, 2, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-4 py-3"><span @class(['rounded-full px-2 py-1 text-xs font-semibold', 'bg-red-100 text-red-700' => $nota->data_expiracao->isPast(), 'bg-amber-100 text-amber-800' => $nota->proximaDoVencimento(), 'bg-emerald-100 text-emerald-700' => ! $nota->data_expiracao->isPast() && ! $nota->proximaDoVencimento()])>{{ $nota->data_expiracao->format('d/m/Y') }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3"><span @class(['rounded-full px-2 py-1 text-xs font-semibold', 'bg-emerald-100 text-emerald-700' => $nota->status === 'ativa', 'bg-slate-200 text-slate-700' => $nota->status === 'arquivada'])>{{ $nota->status === 'ativa' ? 'Ativa' : 'Arquivada' }}</span></td>
                            <td class="max-w-[12rem] px-4 py-3"><div class="truncate" title="{{ $nota->itens->pluck('nome')->join(', ') }}">{{ $nota->itens->count() ? $nota->itens->pluck('nome')->join(', ') : 'Nenhum' }}</div></td>
                            <td class="px-4 py-3">@can('manage-monitors')<a href="{{ route('notas.show', $nota) }}" class="inline-flex rounded-lg bg-ifg-50 px-3 py-2 text-xs font-semibold text-ifg-700 transition hover:bg-ifg-100">Visualizar</a>@endcan</td>
                        </tr>
                    @endforeach
            </tbody></table></div>@endif
        </div>
    </div>

    @if ($showForm)<div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 px-4 py-8"><div class="w-full max-w-4xl bg-white shadow-xl"><div class="flex items-center justify-between border-b px-6 py-4"><h2 class="text-lg font-semibold">{{ $editingId ? 'Editar nota fiscal' : 'Nova nota fiscal' }}</h2><button wire:click="fecharModais" class="text-2xl text-slate-400">&times;</button></div><form wire:submit="salvar" class="space-y-5 p-6"><div class="grid gap-4 md:grid-cols-2"><div><label class="text-xs font-semibold text-slate-600">Número da nota</label><input wire:model="numero" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Chave de acesso (44 dígitos)</label><input wire:model="chave_acesso" maxlength="44" class="mt-1 w-full rounded-lg border-gray-300">@error('chave_acesso')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div><div><label class="text-xs font-semibold text-slate-600">Fornecedor *</label><input wire:model="fornecedor" class="mt-1 w-full rounded-lg border-gray-300">@error('fornecedor')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div><div><label class="text-xs font-semibold text-slate-600">Valor *</label><input wire:model="valor" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Data de emissão *</label><input wire:model="data_emissao" type="date" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Status</label><select wire:model="status" class="mt-1 w-full rounded-lg border-gray-300"><option value="ativa">Ativa</option><option value="arquivada">Arquivada</option></select></div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Arquivo ou imagem (JPG, PNG ou PDF)</label><input wire:model="arquivo" type="file" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-lg border-gray-300">@error('arquivo')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Itens do inventário vinculados</label><div class="mt-2 grid max-h-40 gap-2 overflow-y-auto rounded-lg border border-gray-200 p-3 sm:grid-cols-2">@foreach ($this->itensDisponiveis() as $item)<label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="itemIds" value="{{ $item->id }}">{{ $item->nome }} <span class="text-xs text-slate-400">{{ $item->patrimonio }}</span></label>@endforeach</div></div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Observações</label><textarea wire:model="observacoes" rows="3" class="mt-1 w-full rounded-lg border-gray-300"></textarea></div></div><div class="flex justify-end gap-3 border-t pt-4"><button type="button" wire:click="fecharModais" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancelar</button><button class="rounded-lg bg-ifg-600 px-4 py-2 text-sm font-semibold text-white">Salvar nota fiscal</button></div></form></div></div>@endif

    @if ($showHistory)<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 px-4"><div class="w-full max-w-2xl bg-white shadow-xl"><div class="flex items-center justify-between border-b px-6 py-4"><h2 class="text-lg font-semibold">Histórico da nota fiscal</h2><button wire:click="fecharModais" class="text-2xl text-slate-400">&times;</button></div><div class="max-h-96 divide-y overflow-y-auto px-6">@forelse ($this->historicoAtual() as $registro)<div class="py-4"><p class="text-sm font-semibold text-slate-900">Nota {{ $registro->acao }}</p><p class="mt-1 text-xs text-slate-500">{{ $registro->created_at->format('d/m/Y H:i') }} · {{ data_get($registro->dados, 'fornecedor') }}</p></div>@empty<p class="py-8 text-sm text-slate-500">Nenhum registro de auditoria.</p>@endforelse</div></div></div>@endif

    @if ($viewingId && $this->notaVisualizada())
        @php($notaVisualizada = $this->notaVisualizada())
        @php($arquivoUrl = route('notas.arquivo', $notaVisualizada))
        @php($extensao = strtolower(pathinfo($notaVisualizada->caminho_arquivo, PATHINFO_EXTENSION)))
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 px-4 py-6">
            <div class="flex max-h-full w-full max-w-5xl flex-col overflow-hidden bg-white shadow-xl">
                <div class="flex items-center justify-between gap-4 border-b px-5 py-4">
                    <div class="min-w-0"><h2 class="truncate text-lg font-semibold text-slate-900">{{ $notaVisualizada->numero ?: 'Nota fiscal #'.$notaVisualizada->id }}</h2><p class="truncate text-xs text-slate-500">{{ $notaVisualizada->fornecedor }}</p></div>
                    <div class="flex shrink-0 items-center gap-3"><a href="{{ $arquivoUrl }}" target="_blank" rel="noopener" class="text-xs font-semibold text-ifg-700">Abrir em nova aba</a><button wire:click="fecharModais" class="text-2xl text-slate-400">&times;</button></div>
                </div>
                <div class="min-h-[20rem] overflow-auto bg-slate-100 p-4">
                    @if ($extensao === 'pdf')
                        <iframe src="{{ $arquivoUrl }}" title="Nota fiscal em PDF" class="h-[65vh] min-h-[28rem] w-full bg-white"></iframe>
                    @else
                        <img src="{{ $arquivoUrl }}" alt="Arquivo da nota fiscal {{ $notaVisualizada->numero ?: $notaVisualizada->id }}" class="mx-auto max-h-[65vh] max-w-full object-contain">
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>