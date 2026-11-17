<?php

namespace App\Livewire\Notas;

use App\Models\Item;
use App\Models\NotaFiscal;
use App\Models\NotaFiscalHistorico;
use App\Models\NotificacaoSistema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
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
        abort_unless(auth('web')->check() || auth('monitor')->check(), 403);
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
        return NotificacaoSistema::where('user_id', auth()->id())
            ->where(function ($q) {
                $q->where('titulo', 'like', '%Nota fiscal%')
                    ->orWhere('titulo', 'like', '%nota fiscal%')
                    ->orWhere('mensagem', 'like', '%Nota Fiscal%')
                    ->orWhere('mensagem', 'like', '%nota fiscal%');
            })
            ->latest()
            ->limit(5)
            ->get();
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

    public function render(): View
    {
        return view('livewire.notas.index');
    }
}
