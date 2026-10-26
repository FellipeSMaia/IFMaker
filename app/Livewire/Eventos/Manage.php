<?php

namespace App\Livewire\Eventos;

use App\Models\Evento;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Manage extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;
    public string $deleteTitle = '';
    public string $search = '';
    public string $filterType = 'all';
    public array $eventTypeLabels = [
        'inventario' => 'Inventário',
        'manutencao' => 'Manutenção',
        'reserva' => 'Reserva',
        'treinamento' => 'Treinamento',
    ];
    public string $titulo = '';
    public string $subtitulo = '';
    public string $tipo = 'treinamento';
    public string $descricao = '';
    public string $data_inicio = '';
    public string $data_fim = '';
    public string $local = '';
    public string $responsavel = '';
    public string $status = 'em_breve';
    public string $link_externo = '';
    public string $participacoes = '0';
    public string $alunos_envolvidos = '0';
    public $imagem_capa = null;

    public function mount(): void
    {
        abort_unless(auth('web')->check() || auth('monitor')->check(), 403);
        $this->resetForm();
    }

    protected function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'tipo' => ['required', Rule::in(['inventario', 'manutencao', 'reserva', 'treinamento'])],
            'descricao' => 'nullable|string|max:5000',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'local' => 'nullable|string|max:255',
            'responsavel' => 'nullable|string|max:255',
            'status' => ['required', Rule::in(['inscricoes_abertas', 'em_breve', 'acontecendo', 'encerrado'])],
            'link_externo' => 'nullable|url|max:255',
            'participacoes' => 'required|integer|min:0',
            'alunos_envolvidos' => 'required|integer|min:0',
            'imagem_capa' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $evento = Evento::findOrFail($id);
        $this->editingId = $evento->id;
        $this->titulo = $evento->titulo;
        $this->subtitulo = (string) ($evento->subtitulo ?? '');
        $this->tipo = $evento->tipo;
        $this->descricao = (string) ($evento->descricao ?? '');
        $this->data_inicio = $evento->data_inicio->format('Y-m-d\\TH:i');
        $this->data_fim = $evento->data_fim?->format('Y-m-d\\TH:i') ?? '';
        $this->local = (string) ($evento->local ?? '');
        $this->responsavel = (string) ($evento->responsavel ?? '');
        $this->status = $evento->status;
        $this->link_externo = (string) ($evento->link_externo ?? '');
        $this->participacoes = (string) $evento->participacoes;
        $this->alunos_envolvidos = (string) $evento->alunos_envolvidos;
        $this->imagem_capa = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        $evento = $this->editingId ? Evento::findOrFail($this->editingId) : new Evento();
        $evento->fill([
            'titulo' => $this->titulo,
            'subtitulo' => $this->subtitulo ?: null,
            'tipo' => $this->tipo,
            'descricao' => $this->descricao ?: null,
            'data_inicio' => Carbon::parse($this->data_inicio),
            'data_fim' => $this->data_fim ? Carbon::parse($this->data_fim) : null,
            'local' => $this->local ?: null,
            'responsavel' => $this->responsavel ?: null,
            'status' => $this->status,
            'link_externo' => $this->link_externo ?: null,
            'participacoes' => $this->participacoes,
            'alunos_envolvidos' => $this->alunos_envolvidos,
        ]);

        if ($this->imagem_capa) {
            if ($evento->imagem_capa) {
                Storage::disk('public')->delete($evento->imagem_capa);
            }
            $evento->imagem_capa = $this->imagem_capa->store('eventos', 'public');
        }

        $evento->save();
        session()->flash('success', $this->editingId ? 'Evento atualizado com sucesso.' : 'Evento cadastrado com sucesso.');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $evento = Evento::findOrFail($id);
        $this->deleteId = $evento->id;
        $this->deleteTitle = $evento->titulo;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if (! $this->deleteId) {
            return;
        }

        $evento = Evento::findOrFail($this->deleteId);
        $evento->delete();

        session()->flash('success', 'Evento removido com sucesso.');
        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteTitle = '';
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteTitle = '';
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    public function setFilterType(string $type): void
    {
        $this->filterType = in_array($type, ['all', 'inventario', 'manutencao', 'reserva', 'treinamento'], true)
            ? $type
            : 'all';
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'inscricoes_abertas' => 'Inscrições abertas',
            'em_breve' => 'Em breve',
            'acontecendo' => 'Acontecendo',
            'encerrado' => 'Encerrado',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }

    public function statusClasses(string $status): string
    {
        return match ($status) {
            'inscricoes_abertas' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'em_breve' => 'border-blue-200 bg-blue-50 text-blue-700',
            'acontecendo' => 'border-amber-200 bg-amber-50 text-amber-700',
            'encerrado' => 'border-gray-200 bg-gray-100 text-gray-500',
            default => 'border-gray-200 bg-gray-50 text-gray-600',
        };
    }

    public function typeClasses(string $tipo): string
    {
        return match ($tipo) {
            'manutencao' => 'border-amber-200 bg-amber-50 text-amber-800',
            'reserva' => 'border-blue-200 bg-blue-50 text-blue-800',
            'treinamento' => 'border-purple-200 bg-purple-50 text-purple-800',
            default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        };
    }

    public function typeDotColor(string $tipo): string
    {
        return match ($tipo) {
            'manutencao' => 'bg-amber-500',
            'reserva' => 'bg-blue-500',
            'treinamento' => 'bg-purple-500',
            default => 'bg-emerald-500',
        };
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'titulo', 'subtitulo', 'descricao', 'data_inicio', 'data_fim', 'local', 'responsavel', 'link_externo', 'imagem_capa']);
        $this->tipo = 'treinamento';
        $this->status = 'em_breve';
        $this->participacoes = '0';
        $this->alunos_envolvidos = '0';
        $this->data_inicio = now()->format('Y-m-d\\TH:i');
        $this->showForm = false;
        $this->resetValidation();
    }

    public function getEventosProperty()
    {
        return Evento::query()
            ->when(trim($this->search) !== '', function ($query): void {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('titulo', 'like', $term)
                        ->orWhere('subtitulo', 'like', $term)
                        ->orWhere('descricao', 'like', $term)
                        ->orWhere('local', 'like', $term)
                        ->orWhere('responsavel', 'like', $term);
                });
            })
            ->when($this->filterType !== 'all', fn ($query) => $query->where('tipo', $this->filterType))
            ->orderBy('data_inicio')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.eventos.manage');
    }
}
