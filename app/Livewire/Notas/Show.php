<?php

namespace App\Livewire\Notas;

use App\Models\Item;
use App\Models\NotaFiscal;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Show extends Component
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
        $this->nota->historicos()->create(['user_id' => auth()->id(), 'acao' => 'excluída', 'dados' => ['numero' => $this->nota->numero]]);
        $this->nota->delete();
        session()->flash('success', 'Nota fiscal excluída com sucesso.');
        $this->redirectRoute('notas.index');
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

    public function render(): View
    {
        return view('livewire.notas.show');
    }
}
