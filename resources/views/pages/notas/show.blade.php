<?php

use App\Models\Item;
use App\Models\NotaFiscal;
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

    public NotaFiscal $nota;
    public bool $showForm = false;
    public bool $showHistory = false;
    public bool $showDeleteModal = false;
    public string $numero = '';
    public string $chave_acesso = '';
    public string $fornecedor = '';
    public string $valor = '';
    public string $data_emissao = '';
    public string $observacoes = '';
    public string $status = 'ativa';
    public array $itemIds = [];
    public $arquivo;

    public function mount(NotaFiscal $nota): void
    {
        Gate::authorize('manage-monitors');
        $this->nota = $nota->load('itens');
    }

    public function iniciarEdicao(): void
    {
        $this->numero = (string) ($this->nota->numero ?? '');
        $this->chave_acesso = (string) ($this->nota->chave_acesso ?? '');
        $this->fornecedor = $this->nota->fornecedor;
        $this->valor = (string) $this->nota->valor;
        $this->data_emissao = $this->nota->data_emissao->format('Y-m-d');
        $this->observacoes = (string) ($this->nota->observacoes ?? '');
        $this->status = $this->nota->status;
        $this->itemIds = $this->nota->itens->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->arquivo = null;
        $this->showForm = true;
    }

    public function salvar(): void
    {
        $this->validate([
            'numero' => 'nullable|string|max:255',
            'chave_acesso' => ['nullable', 'string', 'size:44', Rule::unique('notas_fiscais', 'chave_acesso')->ignore($this->nota->id)],
            'fornecedor' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'data_emissao' => 'required|date',
            'observacoes' => 'nullable|string|max:5000',
            'status' => 'required|in:ativa,arquivada',
            'itemIds' => 'array',
            'itemIds.*' => 'integer|exists:itens,id',
            'arquivo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $this->nota->update([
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
            if ($this->nota->caminho_arquivo) {
                Storage::disk('public')->delete($this->nota->caminho_arquivo);
            }
            $this->nota->update(['caminho_arquivo' => $this->arquivo->store('notas-fiscais', 'public')]);
        }

        $this->nota->itens()->sync($this->itemIds);
        $this->nota->historicos()->create(['user_id' => auth()->id(), 'acao' => 'alterada', 'dados' => ['numero' => $this->nota->numero, 'status' => $this->nota->status]]);
        $this->nota->refresh()->load('itens');
        $this->showForm = false;
        session()->flash('success', 'Nota fiscal atualizada com sucesso.');
    }

    public function arquivar(): void
    {
        if ($this->nota->status === 'arquivada') {
            return;
        }

        $this->nota->update(['status' => 'arquivada']);
        $this->nota->historicos()->create(['user_id' => auth()->id(), 'acao' => 'arquivada', 'dados' => ['status' => 'arquivada']]);
        $this->nota->refresh();
        session()->flash('success', 'Nota fiscal arquivada com sucesso.');
    }

    public function excluir(): void
    {
        if ($this->nota->caminho_arquivo) {
            Storage::disk('public')->delete($this->nota->caminho_arquivo);
        }

        $this->nota->historicos()->create(['user_id' => auth()->id(), 'acao' => 'excluída', 'dados' => ['numero' => $this->nota->numero]]);
        $this->nota->delete();
        session()->flash('success', 'Nota fiscal excluída com sucesso.');
        $this->redirectRoute('notas');
    }

    public function fecharModais(): void
    {
        $this->showForm = false;
        $this->showHistory = false;
        $this->showDeleteModal = false;
    }

    public function itensDisponiveis()
    {
        return Item::query()->orderBy('nome')->get();
    }

    public function arquivoUrl(): ?string
    {
        return $this->nota->caminho_arquivo ? route('notas.arquivo', $this->nota) : null;
    }

    public function arquivoDownloadUrl(): ?string
    {
        return $this->nota->caminho_arquivo ? route('notas.arquivo', [$this->nota, 'download' => 1]) : null;
    }

    public function arquivoExtensao(): string
    {
        return strtolower(pathinfo((string) $this->nota->caminho_arquivo, PATHINFO_EXTENSION));
    }
};
?>

<div>
    <div class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0"><a href="{{ route('notas.index') }}" class="text-xs font-semibold text-ifg-700">&larr; Voltar para notas fiscais</a><p class="mt-4 text-[10px] font-medium uppercase tracking-[0.18em] text-gray-500">Detalhes da nota fiscal</p><div class="mt-1 flex flex-wrap items-center gap-3"><h1 class="truncate text-xl font-semibold tracking-tight text-gray-900">{{ $nota->numero ?: 'Nota fiscal #'.$nota->id }}</h1><span @class(['rounded-full px-2.5 py-1 text-xs font-semibold', 'bg-emerald-100 text-emerald-700' => $nota->status === 'ativa', 'bg-slate-200 text-slate-700' => $nota->status === 'arquivada'])>{{ $nota->status === 'ativa' ? 'Ativa' : 'Arquivada' }}</span></div></div>
                <div class="flex flex-wrap gap-2"><button wire:click="iniciarEdicao" class="rounded-lg bg-ifg-600 px-3 py-2 text-xs font-semibold text-white hover:bg-ifg-700">Editar</button><button wire:click="$set('showHistory', true)" class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">Histórico</button>@if ($nota->status === 'ativa')<button wire:click="arquivar" class="rounded-lg border border-amber-300 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-50">Arquivar</button>@endif<button wire:click="$set('showDeleteModal', true)" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Deletar</button></div>
            </div>
        </div>

        @if (session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
        <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white"><div class="flex items-center justify-between border-b border-gray-100 px-5 py-4"><h2 class="text-sm font-semibold text-gray-900">Arquivo da nota</h2>@if ($this->arquivoUrl())<div class="flex gap-3"><a href="{{ $this->arquivoUrl() }}" target="_blank" rel="noopener" class="text-xs font-semibold text-ifg-700">Abrir</a><a href="{{ $this->arquivoDownloadUrl() }}" class="text-xs font-semibold text-ifg-700">Baixar</a></div>@endif</div><div class="flex min-h-[28rem] items-center justify-center bg-slate-100 p-4">@if (! $this->arquivoUrl())<p class="text-sm text-slate-500">Nenhum arquivo anexado.</p>@elseif ($this->arquivoExtensao() === 'pdf')<iframe src="{{ $this->arquivoUrl() }}" title="Nota fiscal em PDF" class="h-[65vh] min-h-[28rem] w-full bg-white"></iframe>@else<img src="{{ $this->arquivoUrl() }}" alt="Nota fiscal {{ $nota->numero ?: $nota->id }}" class="max-h-[65vh] max-w-full object-contain">@endif</div></section>
            <section class="rounded-xl border border-gray-200 bg-white"><div class="border-b border-gray-100 px-5 py-4"><h2 class="text-sm font-semibold text-gray-900">Informações completas</h2></div><dl class="divide-y divide-gray-100 px-5"><div class="py-3"><dt class="text-xs text-slate-500">Número</dt><dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $nota->numero ?: 'Não informado' }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Chave de acesso</dt><dd class="mt-1 break-all text-sm font-medium text-slate-900">{{ $nota->chave_acesso ?: 'Não informada' }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Fornecedor</dt><dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $nota->fornecedor }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Valor</dt><dd class="mt-1 text-sm font-medium text-slate-900">R$ {{ number_format((float) $nota->valor, 2, ',', '.') }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Emissão / expiração</dt><dd class="mt-1 text-sm font-medium text-slate-900">{{ $nota->data_emissao->format('d/m/Y') }} &middot; {{ $nota->data_expiracao->format('d/m/Y') }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Status</dt><dd class="mt-1 text-sm font-medium text-slate-900">{{ ucfirst($nota->status) }}</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Itens vinculados</dt><dd class="mt-1 space-y-1 text-sm text-slate-900">@forelse ($nota->itens as $item)<div class="break-words">{{ $item->nome }} <span class="text-xs text-slate-500">{{ $item->patrimonio }}</span></div>@empty<span class="text-slate-500">Nenhum item vinculado.</span>@endforelse</dd></div><div class="py-3"><dt class="text-xs text-slate-500">Observações</dt><dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-700">{{ $nota->observacoes ?: 'Sem observações.' }}</dd></div></dl></section>
        </div>
    </div>

    @if ($showForm)<div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/50 px-4 py-8"><div class="w-full max-w-4xl bg-white shadow-xl"><div class="flex items-center justify-between border-b px-6 py-4"><h2 class="text-lg font-semibold">Editar nota fiscal</h2><button wire:click="fecharModais" aria-label="Fechar" class="text-2xl leading-none text-slate-400 hover:text-slate-700">&times;</button></div><form wire:submit="salvar" class="space-y-5 p-6"><div class="grid gap-4 md:grid-cols-2"><div><label class="text-xs font-semibold text-slate-600">Número</label><input wire:model="numero" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Chave de acesso</label><input wire:model="chave_acesso" maxlength="44" class="mt-1 w-full rounded-lg border-gray-300">@error('chave_acesso')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div><div><label class="text-xs font-semibold text-slate-600">Fornecedor *</label><input wire:model="fornecedor" class="mt-1 w-full rounded-lg border-gray-300">@error('fornecedor')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div><div><label class="text-xs font-semibold text-slate-600">Valor *</label><input wire:model="valor" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Data de emissão *</label><input wire:model="data_emissao" type="date" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="text-xs font-semibold text-slate-600">Status</label><select wire:model="status" class="mt-1 w-full rounded-lg border-gray-300"><option value="ativa">Ativa</option><option value="arquivada">Arquivada</option></select></div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Substituir arquivo</label><input wire:model="arquivo" type="file" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-lg border-gray-300"></div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Itens vinculados</label><div class="mt-2 grid max-h-40 gap-2 overflow-y-auto rounded-lg border border-gray-200 p-3 sm:grid-cols-2">@foreach ($this->itensDisponiveis() as $item)<label class="flex min-w-0 items-center gap-2 text-sm"><input type="checkbox" wire:model="itemIds" value="{{ $item->id }}"><span class="truncate" title="{{ $item->nome }}">{{ $item->nome }}</span></label>@endforeach</div></div><div class="md:col-span-2"><label class="text-xs font-semibold text-slate-600">Observações</label><textarea wire:model="observacoes" rows="3" class="mt-1 w-full rounded-lg border-gray-300"></textarea></div></div><div class="flex justify-end gap-3 border-t pt-4"><button type="button" wire:click="fecharModais" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Fechar</button><button class="rounded-lg bg-ifg-600 px-4 py-2 text-sm font-semibold text-white">Salvar alterações</button></div></form></div></div>@endif

    @if ($showHistory)<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4"><div class="w-full max-w-2xl bg-white shadow-xl"><div class="flex items-center justify-between border-b px-6 py-4"><h2 class="text-lg font-semibold">Histórico da nota</h2><button wire:click="fecharModais" aria-label="Fechar" class="text-2xl leading-none text-slate-400 hover:text-slate-700">&times;</button></div><div class="max-h-96 divide-y overflow-y-auto px-6">@forelse ($nota->historicos()->latest()->get() as $registro)<div class="py-4"><p class="text-sm font-semibold text-slate-900">Nota {{ $registro->acao }}</p><p class="mt-1 text-xs text-slate-500">{{ $registro->created_at->format('d/m/Y H:i') }} · {{ data_get($registro->dados, 'fornecedor', $nota->fornecedor) }}</p></div>@empty<p class="py-8 text-sm text-slate-500">Nenhum registro de auditoria.</p>@endforelse</div><div class="border-t px-6 py-4 text-right"><button wire:click="fecharModais" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Fechar</button></div></div></div>@endif

    @if ($showDeleteModal)<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4"><div class="w-full max-w-md bg-white p-6 shadow-xl"><div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-semibold text-slate-900">Excluir nota fiscal?</h2><p class="mt-2 text-sm text-slate-600">Esta ação remove a nota e o arquivo anexado permanentemente.</p></div><button wire:click="fecharModais" aria-label="Fechar" class="text-2xl leading-none text-slate-400 hover:text-slate-700">&times;</button></div><div class="mt-6 flex justify-end gap-3"><button wire:click="fecharModais" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancelar</button><button wire:click="excluir" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Confirmar exclusão</button></div></div></div>@endif
</div>