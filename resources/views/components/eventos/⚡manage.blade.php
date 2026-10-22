<?php

use App\Models\Evento;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component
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

    public function create(): void { $this->resetForm(); $this->showForm = true; }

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
            'titulo' => $this->titulo, 'subtitulo' => $this->subtitulo ?: null, 'tipo' => $this->tipo,
            'descricao' => $this->descricao ?: null, 'data_inicio' => Carbon::parse($this->data_inicio),
            'data_fim' => $this->data_fim ? Carbon::parse($this->data_fim) : null, 'local' => $this->local ?: null,
            'responsavel' => $this->responsavel ?: null, 'status' => $this->status,
            'link_externo' => $this->link_externo ?: null, 'participacoes' => $this->participacoes,
            'alunos_envolvidos' => $this->alunos_envolvidos,
        ]);
        if ($this->imagem_capa) {
            if ($evento->imagem_capa) Storage::disk('public')->delete($evento->imagem_capa);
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
        if (! $this->deleteId) return;
        $evento = Evento::findOrFail($this->deleteId);
        if ($evento->imagem_capa) Storage::disk('public')->delete($evento->imagem_capa);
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

    public function cancel(): void { $this->resetForm(); }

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
};
?>

@php
    $eventos = $this->eventos;
    $agendaRapida = $eventos->where('data_inicio', '>=', now())->sortBy('data_inicio')->take(5);
    $totalEventos = $eventos->count();
    $proximos = $eventos->where('data_inicio', '>=', now())->count();
    $inscricoesAbertas = $eventos->where('status', 'inscricoes_abertas')->count();
    $encerrados = $eventos->where('status', 'encerrado')->count();
    $categorias = $eventos->pluck('tipo')->unique()->count();
    $laboratorios = $eventos->pluck('local')->filter()->unique()->count();
    $responsaveis = $eventos->pluck('responsavel')->filter()->unique()->count();

    $meses = ['01' => 'JAN', '02' => 'FEV', '03' => 'MAR', '04' => 'ABR', '05' => 'MAI', '06' => 'JUN', '07' => 'JUL', '08' => 'AGO', '09' => 'SET', '10' => 'OUT', '11' => 'NOV', '12' => 'DEZ'];
    $mesesExtenso = ['01' => 'janeiro', '02' => 'fevereiro', '03' => 'março', '04' => 'abril', '05' => 'maio', '06' => 'junho', '07' => 'julho', '08' => 'agosto', '09' => 'setembro', '10' => 'outubro', '11' => 'novembro', '12' => 'dezembro'];
    $tipoCores = [
        'manutencao' => 'bg-amber-100 text-amber-800 border-amber-200',
        'reserva' => 'bg-blue-100 text-blue-800 border-blue-200',
        'inventario' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'treinamento' => 'bg-purple-100 text-purple-800 border-purple-200',
    ];
    $tipoDestaques = [
        'manutencao' => 'bg-amber-500',
        'reserva' => 'bg-blue-500',
        'inventario' => 'bg-emerald-600',
        'treinamento' => 'bg-purple-500',
    ];
@endphp

<div class="space-y-5">
    {{-- Sprite local dos ícones do design. --}}
    <svg aria-hidden="true" class="hidden">
        <defs>
            <symbol id="event-icon-calendar" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </symbol>
            <symbol id="event-icon-clock" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </symbol>
            <symbol id="event-icon-pin" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s6-5.1 6-11a6 6 0 1 0-12 0c0 5.9 6 11 6 11Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
            </symbol>
            <symbol id="event-icon-user" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </symbol>
            <symbol id="event-icon-grid" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
            </symbol>
            <symbol id="event-icon-flask" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
            </symbol>
            <symbol id="event-icon-users" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </symbol>
            <symbol id="event-icon-archive" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </symbol>
            <symbol id="event-icon-search" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </symbol>
            <symbol id="event-icon-plus" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </symbol>
            <symbol id="event-icon-external" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </symbol>
        </defs>
    </svg>

    {{-- Hero --}}
    <section class="relative min-h-56 overflow-hidden rounded-2xl bg-ifg-950 bg-[url('https://images.unsplash.com/photo-1602052577122-f73b9710adba?auto=format&fit=crop&w=1600&q=85')] bg-cover bg-center shadow-sm before:absolute before:inset-0 before:bg-gradient-to-r before:from-ifg-950/95 before:via-ifg-950/80 before:to-ifg-950/20">
        <div class="relative z-10 flex min-h-56 max-w-2xl flex-col justify-center p-8 text-white">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 bg-white/10 backdrop-blur-sm">
                <svg class="h-6 w-6 text-ifg-300" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-calendar" /></svg>
            </div>
            <h1 class="text-3xl font-bold tracking-tight">Laboratório em Ação</h1>
            <div class="mt-1 text-lg font-medium text-ifg-100">Eventos e atividades dos laboratórios</div>
            <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/75">
                Acompanhe inventários, manutenções, reservas e treinamentos programados para a comunidade acadêmica do IFG.
            </p>
        </div>
        <div class="absolute bottom-5 right-6 z-10 hidden items-center gap-2 rounded-full border border-white/15 bg-black/20 px-3 py-1.5 text-xs text-white/80 backdrop-blur-sm lg:flex">
            <span class="h-2 w-2 rounded-full bg-ifg-300"></span>
            Agenda atualizada
        </div>
    </section>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Indicadores --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Total de Eventos', 'value' => $totalEventos, 'sub' => $categorias.' categorias', 'icon' => 'calendar', 'color' => 'bg-emerald-100 text-emerald-700'],
            ['label' => 'Próximos Eventos', 'value' => $proximos, 'sub' => 'Programados', 'icon' => 'clock', 'color' => 'bg-blue-100 text-blue-600'],
            ['label' => 'Inscrições Abertas', 'value' => $inscricoesAbertas, 'sub' => 'Recebendo inscrições', 'icon' => 'users', 'color' => 'bg-purple-100 text-purple-700'],
            ['label' => 'Encerrados', 'value' => $encerrados, 'sub' => 'Histórico', 'icon' => 'archive', 'color' => 'bg-amber-100 text-amber-700'],
        ] as $stat)
            <article class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['color'] }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-{{ $stat['icon'] }}" /></svg>
                </div>
                <div class="min-w-0">
                    <div class="mb-1 text-xs font-medium text-gray-500">{{ $stat['label'] }}</div>
                    <div class="mb-1 text-2xl font-bold leading-none text-gray-900">{{ $stat['value'] }}</div>
                    <div class="text-xs text-gray-500">{{ $stat['sub'] }}</div>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Filtros, busca e ações --}}
    <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-3 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div class="filter-group">
            @foreach (['all', 'inventario', 'manutencao', 'reserva', 'treinamento'] as $type)
                <button
                    type="button"
                    wire:click="setFilterType('{{ $type }}')"
                    wire:key="event-filter-{{ $type }}"
                    @class(['filter-button', 'is-active shadow-sm' => $filterType === $type])
                >
                    {{ $type === 'all' ? 'Todos os eventos' : $eventTypeLabels[$type] }}
                </button>
            @endforeach
        </div>
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            <label class="relative">
                <span class="sr-only">Buscar eventos</span>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-search" /></svg>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar eventos..." class="app-search-input w-52">
            </label>
            <a href="{{ route('eventos.index') }}" target="_blank" class="secondary-button py-2">Ver página pública</a>
            <button type="button" wire:click="create" class="primary-button py-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><use href="#event-icon-plus" /></svg>
                Novo Evento
            </button>
        </div>
    </div>

    {{-- Eventos + agenda --}}
    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_18rem]">
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="card-icon">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-calendar" /></svg>
                    </div>
                    <div>
                        <div class="card-title">Eventos</div>
                        <div class="card-subtitle">Programação dos laboratórios</div>
                    </div>
                </div>
                <span class="font-mono text-xs text-gray-400">{{ $totalEventos }} na agenda</span>
            </div>

            <div class="grid gap-3 md:grid-cols-2 2xl:grid-cols-3">
                @forelse ($eventos as $evento)
                    <article wire:key="evento-card-{{ $evento->id }}" class="group flex min-h-64 min-w-0 flex-col rounded-xl border border-gray-200 bg-white p-4 transition-all hover:-translate-y-0.5 hover:border-ifg-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="rounded-lg bg-ifg-50 px-3 py-2 text-center text-ifg-800">
                                <div class="font-mono text-xl font-semibold leading-none">{{ $evento->data_inicio->format('d') }}</div>
                                <div class="mt-1 text-xs font-semibold">{{ $meses[$evento->data_inicio->format('m')] }}</div>
                            </div>
                            <div class="flex flex-col items-end gap-1.5">
                                <span class="rounded-md border px-2 py-1 text-xs font-medium {{ $tipoCores[$evento->tipo] ?? $tipoCores['inventario'] }}">
                                    {{ $eventTypeLabels[$evento->tipo] ?? 'Evento' }}
                                </span>
                                <span class="rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $this->statusClasses($evento->status) }}">
                                    {{ $this->statusLabel($evento->status) }}
                                </span>
                            </div>
                        </div>
                        <h3 class="mt-4 line-clamp-2 text-sm font-semibold leading-snug text-gray-900">{{ $evento->titulo }}</h3>
                        <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-gray-500">{{ $evento->descricao ?: $evento->subtitulo ?: 'Programação acadêmica do laboratório.' }}</p>
                        <div class="mt-auto space-y-2 border-t border-gray-100 pt-3 text-xs text-gray-500">
                            <div class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 shrink-0 text-ifg-600" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-clock" /></svg>
                                {{ $evento->data_inicio->format('d/m/Y \à\s H:i') }}
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 shrink-0 text-ifg-600" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-pin" /></svg>
                                <span class="truncate">{{ $evento->local ?: 'Local a definir' }}</span>
                            </div>
                            @if ($evento->responsavel)
                                <div class="flex items-center gap-2">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-ifg-600" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-user" /></svg>
                                    <span class="truncate">{{ $evento->responsavel }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-3 text-xs font-semibold">
                            <button type="button" wire:click="edit({{ $evento->id }})" class="text-ifg-700 transition-colors hover:text-ifg-600">Editar</button>
                            <button type="button" wire:click="confirmDelete({{ $evento->id }})" class="text-red-600 transition-colors hover:text-red-700">Excluir</button>
                            @if ($evento->link_externo)
                                <a href="{{ $evento->link_externo }}" target="_blank" rel="noopener" class="ml-auto inline-flex items-center gap-1 text-gray-500 transition-colors hover:text-ifg-700">
                                    Site
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2"><use href="#event-icon-external" /></svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                        <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5"><use href="#event-icon-calendar" /></svg>
                        <h3 class="mt-3 text-sm font-semibold text-gray-900">Nenhum evento encontrado</h3>
                        <p class="mt-1 text-xs text-gray-500">Cadastre um novo evento para começar.</p>
                        <button type="button" wire:click="create" class="primary-button mt-4">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><use href="#event-icon-plus" /></svg>
                            Novo Evento
                        </button>
                    </div>
                @endforelse
            </div>
        </section>

        <aside class="self-start rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center gap-2.5">
                <div class="card-icon">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-clock" /></svg>
                </div>
                <div>
                    <div class="card-title">Agenda de {{ $mesesExtenso[now()->format('m')] }}</div>
                    <div class="card-subtitle">Próximas atividades</div>
                </div>
            </div>
            @if ($agendaRapida->isNotEmpty())
                <div class="space-y-1">
                    @foreach ($agendaRapida as $evento)
                        <div wire:key="agenda-{{ $evento->id }}" class="flex gap-3 rounded-lg p-2.5 transition-colors hover:bg-gray-50">
                            <div class="flex flex-col items-center">
                                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $tipoDestaques[$evento->tipo] ?? $tipoDestaques['inventario'] }}"></span>
                                @if (! $loop->last)
                                    <span class="mt-1 h-full w-px bg-gray-200"></span>
                                @endif
                            </div>
                            <div class="min-w-0 pb-2">
                                <div class="font-mono text-xs font-medium text-ifg-700">{{ $evento->data_inicio->format('d/m · H:i') }}</div>
                                <div class="mt-1 text-xs font-medium leading-snug text-gray-800">{{ $evento->titulo }}</div>
                                <div class="mt-1 truncate text-xs text-gray-400">{{ $evento->local ?: 'Local a definir' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-6 text-center text-xs text-gray-400">Nenhuma atividade programada.</p>
            @endif
        </aside>
    </div>

    {{-- Linha do tempo + números --}}
    @if ($eventos->isNotEmpty())
        <div class="grid gap-5 xl:grid-cols-[minmax(0,1.3fr)_minmax(22rem,.7fr)] xl:items-start">
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="card-icon">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-grid" /></svg>
                        </div>
                        <div>
                            <div class="card-title">Linha do tempo</div>
                            <div class="card-subtitle">Visão completa da programação</div>
                        </div>
                    </div>
                    <span class="rounded-full bg-ifg-50 px-2.5 py-1 text-xs font-medium text-ifg-700">{{ now()->year }}</span>
                </div>
                <div class="relative ml-2 before:absolute before:bottom-3 before:left-2 before:top-3 before:w-px before:bg-ifg-200">
                    @foreach ($eventos as $evento)
                        <article wire:key="timeline-{{ $evento->id }}" class="relative grid gap-3 py-3 pl-9 sm:grid-cols-[7rem_minmax(0,1fr)_auto] sm:items-start">
                            <span class="absolute left-0.5 top-5 h-3.5 w-3.5 rounded-full border-2 border-white ring-1 ring-gray-200 {{ $tipoDestaques[$evento->tipo] ?? $tipoDestaques['inventario'] }}"></span>
                            <div>
                                <div class="font-mono text-xs font-medium text-gray-800">{{ $evento->data_inicio->format('d/m/Y') }}</div>
                                <div class="mt-1 font-mono text-xs text-gray-400">{{ $evento->data_inicio->format('H:i') }}</div>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-gray-900">{{ $evento->titulo }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-500">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-pin" /></svg>
                                        {{ $evento->local ?: 'Local a definir' }}
                                    </span>
                                    <span class="rounded-md border px-1.5 py-0.5 text-[10px] font-medium {{ $this->statusClasses($evento->status) }}">{{ $this->statusLabel($evento->status) }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 sm:justify-end">
                                <span class="text-xs text-gray-500">{{ $evento->responsavel ?: '—' }}</span>
                                <button type="button" wire:click="edit({{ $evento->id }})" class="text-xs font-semibold text-ifg-700 transition-colors hover:text-ifg-600">Editar</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-2.5">
                    <div class="card-icon">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-grid" /></svg>
                    </div>
                    <div>
                        <div class="card-title">Eventos em números</div>
                        <div class="card-subtitle">Panorama da agenda acadêmica</div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ([
                        ['Eventos', $totalEventos, 'calendar', 'bg-ifg-50 text-ifg-700'],
                        ['Categorias', $categorias, 'grid', 'bg-blue-50 text-blue-700'],
                        ['Laboratórios', $laboratorios, 'flask', 'bg-amber-50 text-amber-700'],
                        ['Responsáveis', $responsaveis, 'users', 'bg-purple-50 text-purple-700'],
                    ] as [$label, $value, $icon, $classes])
                        <div wire:key="stat-{{ $label }}" class="rounded-xl p-4 {{ $classes }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-{{ $icon }}" /></svg>
                            <div class="mt-4 font-mono text-2xl font-semibold">{{ $value }}</div>
                            <div class="mt-1 text-xs font-medium">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 rounded-xl border border-ifg-100 bg-ifg-50/70 p-4">
                    <div class="text-xs font-semibold text-ifg-800">Organização e transparência</div>
                    <p class="mt-1 text-xs leading-relaxed text-ifg-700">
                        Centralize a programação dos laboratórios e mantenha toda a comunidade acadêmica informada.
                    </p>
                </div>
            </section>
        </div>
    @endif

    {{-- Modal de formulário --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-950/40 p-4" wire:click.self="cancel">
            <section class="my-6 max-h-[calc(100vh-3rem)] w-full max-w-3xl overflow-y-auto rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="card-icon">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75"><use href="#event-icon-calendar" /></svg>
                        </div>
                        <div>
                            <h2 class="card-title">{{ $editingId ? 'Editar evento' : 'Novo evento' }}</h2>
                            <p class="card-subtitle">Informações da agenda</p>
                        </div>
                    </div>
                    <button type="button" wire:click="cancel" class="app-icon-button" aria-label="Fechar">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <form wire:submit.prevent="save" class="grid gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="form-label">Título *</label>
                        <input wire:model="titulo" class="form-input" placeholder="Nome do evento">
                        @error('titulo') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Subtítulo</label>
                        <input wire:model="subtitulo" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Tipo *</label>
                        <select wire:model="tipo" class="form-input">
                            <option value="inventario">Inventário</option>
                            <option value="manutencao">Manutenção</option>
                            <option value="reserva">Reserva</option>
                            <option value="treinamento">Treinamento</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Início *</label>
                        <input wire:model="data_inicio" type="datetime-local" class="form-input">
                        @error('data_inicio') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Fim</label>
                        <input wire:model="data_fim" type="datetime-local" class="form-input">
                        @error('data_fim') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Local</label>
                        <input wire:model="local" class="form-input" placeholder="Laboratório, sala...">
                    </div>

                    <div>
                        <label class="form-label">Responsável</label>
                        <input wire:model="responsavel" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Status *</label>
                        <select wire:model="status" class="form-input">
                            <option value="em_breve">Em breve</option>
                            <option value="inscricoes_abertas">Inscrições abertas</option>
                            <option value="acontecendo">Acontecendo</option>
                            <option value="encerrado">Encerrado</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Imagem de capa</label>
                        <input wire:model="imagem_capa" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-600 file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">
                        @error('imagem_capa') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Site do evento</label>
                        <input wire:model="link_externo" type="url" class="form-input" placeholder="https://...">
                        @error('link_externo') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Participações</label>
                        <input wire:model="participacoes" type="number" min="0" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Alunos envolvidos</label>
                        <input wire:model="alunos_envolvidos" type="number" min="0" class="form-input">
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label">Descrição</label>
                        <textarea wire:model="descricao" rows="4" class="form-input" placeholder="Detalhes do evento..."></textarea>
                    </div>

                    <div class="form-actions md:col-span-2">
                        <button type="button" wire:click="cancel" class="secondary-button py-2">Cancelar</button>
                        <button type="submit" class="primary-button py-2">{{ $editingId ? 'Atualizar evento' : 'Salvar evento' }}</button>
                    </div>
                </form>
            </section>
        </div>
    @endif

    {{-- Modal de confirmação de exclusão --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/40 p-4" wire:click.self="cancelDelete">
            <div class="w-full max-w-sm rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100">
                        <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-gray-900">Excluir evento</h3>
                        <p class="mt-1 text-xs text-gray-500">Deseja realmente excluir o evento <strong class="text-gray-700">{{ $deleteTitle }}</strong>? Esta ação não pode ser desfeita.</p>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="cancelDelete" class="secondary-button">Cancelar</button>
                    <button type="button" wire:click="delete" class="danger-button">Excluir</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Conquistas --}}
    <livewire:eventos.conquista />
</div>
