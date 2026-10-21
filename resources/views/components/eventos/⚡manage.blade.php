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
@endphp

<div class="min-h-screen w-full bg-[#f5f7f6] px-4 py-5 sm:px-5 lg:px-6">
    <div class="w-full space-y-5">

        {{-- CABEÇALHO --}}
        <section class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900">Gerenciamento de Eventos</h1>
            </div>
            <button type="button" wire:click="create" class="inline-flex items-center justify-center gap-2 rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-ifg-700">
                <span class="text-lg leading-none">+</span>
                Novo Evento
            </button>
        </section>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- CARDS DE INDICADORES --}}
        <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Total de Eventos', 'value' => $totalEventos, 'sub' => $categorias . ' categorias', 'icon' => 'calendar', 'color' => 'bg-emerald-100 text-emerald-700'],
                ['label' => 'Próximos Eventos', 'value' => $proximos, 'sub' => 'Programados', 'icon' => 'clock', 'color' => 'bg-blue-100 text-blue-600'],
                ['label' => 'Inscrições Abertas', 'value' => $inscricoesAbertas, 'sub' => 'Recebendo inscrições', 'icon' => 'users', 'color' => 'bg-purple-100 text-purple-700'],
                ['label' => 'Encerrados', 'value' => $encerrados, 'sub' => 'Histórico', 'icon' => 'archive', 'color' => 'bg-amber-100 text-amber-700'],
            ] as $stat)
                <article class="flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['color'] }}">
                        @if ($stat['icon'] === 'calendar')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6.75 3v2.25M17.25 3v2.25M3 9h18m-18 0v9.75A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V9M3 9V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5V9"/></svg>
                        @elseif ($stat['icon'] === 'clock')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                        @elseif ($stat['icon'] === 'users')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m9-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m21 8-9-5-9 5m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8M3 8v8l9 5"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-gray-500">{{ $stat['label'] }}</p>
                        <p class="mt-0.5 font-mono text-2xl font-bold leading-none text-gray-900">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-[12px] text-gray-400">{{ $stat['sub'] }}</p>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- FILTROS E BUSCA --}}
        <section class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-3 shadow-sm md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                @foreach (['all', 'inventario', 'manutencao', 'reserva', 'treinamento'] as $type)
                    <button
                        type="button"
                        wire:click="setFilterType('{{ $type }}')"
                        wire:key="event-filter-{{ $type }}"
                        @class([
                            'rounded-lg border px-3 py-1.5 text-xs font-medium transition-all',
                            'border-ifg-600 bg-ifg-600 text-white shadow-sm' => $filterType === $type,
                            'border-gray-200 bg-white text-gray-600 hover:border-ifg-300 hover:text-ifg-700' => $filterType !== $type,
                        ])
                    >
                        {{ $type === 'all' ? 'Todos' : $eventTypeLabels[$type] }}
                    </button>
                @endforeach
            </div>
            <div class="relative w-full sm:w-56">
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar eventos..." class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2 pl-9 pr-3 text-xs outline-none transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
            </div>
        </section>

        {{-- CONTEÚDO PRINCIPAL: CARDS + SIDEBAR --}}
        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_300px]">

            {{-- GRID DE CARDS DE EVENTOS --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Eventos</h2>
                        <p class="mt-0.5 text-xs text-gray-500">Programação dos laboratórios</p>
                    </div>
                    <span class="rounded-full bg-gray-100 px-2.5 py-1 font-sans text-[12px] font-semibold text-gray-600">{{ $totalEventos }} {{ $totalEventos === 1 ? 'evento' : 'eventos' }}</span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($eventos as $evento)
                        <article wire:key="evento-card-{{ $evento->id }}" class="group flex min-w-0 flex-col rounded-xl border border-gray-200 bg-white p-4 transition hover:border-ifg-300 hover:shadow-md">
                            {{-- Cabeçalho: Data + Badge Tipo --}}
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex h-12 w-11 shrink-0 flex-col items-center justify-center rounded-lg bg-emerald-50 font-mono text-ifg-700">
                                    <strong class="text-lg leading-none">{{ $evento->data_inicio->format('d') }}</strong>
                                    <span class="text-[9px] font-sans uppercase">{{ $evento->data_inicio->translatedFormat('M') }}</span>
                                </div>
                                <span class="rounded-md border px-2 py-0.5 text-[10px] font-sans {{ $this->typeClasses($evento->tipo) }}">
                                    {{ $eventTypeLabels[$evento->tipo] ?? 'Evento' }}
                                </span>
                            </div>

                            {{-- Título e descrição --}}
                            <h3 class="mt-3 line-clamp-2 text-sm font-bold leading-snug text-gray-900">{{ $evento->titulo }}</h3>
                            <p class="mt-1 line-clamp-2 text-[11px] leading-relaxed text-gray-500">{{ $evento->descricao ?: $evento->subtitulo ?: 'Programação acadêmica do laboratório.' }}</p>

                            {{-- Status --}}
                            <div class="mt-2">
                                <span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-medium {{ $this->statusClasses($evento->status) }}">
                                    {{ $this->statusLabel($evento->status) }}
                                </span>
                            </div>

                            {{-- Metadados --}}
                            <div class="mt-auto space-y-1 border-t border-gray-100 pt-3 text-[12px] text-gray-500">
                                <p class="flex items-center gap-1">
                                    <svg class="h-3 w-3 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                                    {{ $evento->data_inicio->format('d/m/Y \à\s H:i') }}
                                </p>
                                <p class="flex items-center gap-1">
                                    <svg class="h-3 w-3 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                    {{ $evento->local ?: 'Local a definir' }}
                                </p>
                                @if ($evento->responsavel)
                                    <p class="flex items-center gap-1">
                                        <svg class="h-3 w-3 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0"/></svg>
                                        {{ $evento->responsavel }}
                                    </p>
                                @endif
                            </div>

                            {{-- Ações --}}
                            <div class="mt-3 flex items-center gap-2 border-t border-gray-100 pt-3">
                                <button type="button" wire:click="edit({{ $evento->id }})" class="text-[11px] font-semibold text-ifg-700 transition hover:text-ifg-800 hover:underline">
                                    Editar
                                </button>
                                <span class="text-gray-200">·</span>
                                <button type="button" wire:click="confirmDelete({{ $evento->id }})" class="text-[11px] font-semibold text-red-600 transition hover:text-red-700 hover:underline">
                                    Excluir
                                </button>
                                @if ($evento->link_externo)
                                    <span class="text-gray-200">·</span>
                                    <a href="{{ $evento->link_externo }}" target="_blank" rel="noopener" class="text-[11px] font-semibold text-blue-600 transition hover:text-blue-700 hover:underline">
                                        Site ↗
                                    </a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6.75 3v2.25M17.25 3v2.25M3 9h18m-18 0v9.75A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V9M3 9V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5V9"/></svg>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Nenhum evento encontrado</h3>
                            <p class="mt-1 text-xs text-gray-500">Cadastre um novo evento para começar.</p>
                            <button type="button" wire:click="create" class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-ifg-600 px-3 py-2 text-xs font-semibold text-white hover:bg-ifg-700">
                                <span class="text-sm leading-none">+</span> Novo Evento
                            </button>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- SIDEBAR --}}
            <div class="space-y-4">

                {{-- AGENDA RÁPIDA --}}
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-sans text-gray-900">Agenda rápida</h2>
                    <p class="mt-1 text-xs text-gray-500">Próximas atividades</p>

                    @if ($agendaRapida->isNotEmpty())
                        <div class="relative mt-5 space-y-4 border-l border-gray-200 pl-4">
                            @foreach ($agendaRapida as $evento)
                                <div wire:key="agenda-{{ $evento->id }}" class="relative">
                                    <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full border-2 border-white {{ $this->typeDotColor($evento->tipo) }}"></span>
                                    <p class="font-mono text-[12px] font-sans text-ifg-700">{{ $evento->data_inicio->format('d/m/Y · H:i') }}</p>
                                    <p class="mt-0.5 text-xs font-sans leading-snug text-gray-900">{{ $evento->titulo }}</p>
                                    <p class="text-[12px] text-gray-400">{{ $evento->local ?: 'Local a definir' }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-xs text-gray-400">Nenhuma atividade programada.</p>
                    @endif
                </section>

                
            </div>
        </div>

        {{-- LINHA DO TEMPO --}}
        @if ($eventos->isNotEmpty())
            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_300px] lg:items-start">
                
                {{-- SESSÃO ESQUERDA: LINHA DO TEMPO --}}
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-gray-900">Linha do tempo</h2>
                            <p class="mt-1 text-xs text-gray-500">Visão completa da programação</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 font-mono text-[10px] font-semibold text-ifg-700">{{ now()->year }}</span>
                    </div>

                    <div class="relative border-l-2 border-emerald-200 pl-4">
                        @foreach ($eventos as $evento)
                            <div wire:key="timeline-{{ $evento->id }}" class="relative grid gap-2 border-b border-gray-100 py-3 last:border-0 sm:grid-cols-[95px_minmax(0,1fr)_auto] sm:items-center">
                                <span class="absolute -left-[22px] top-4 h-3 w-3 rounded-full border-2 border-white {{ $this->typeDotColor($evento->tipo) }}"></span>

                                <div class="font-sans text-[12px] text-gray-500">
                                    {{ $evento->data_inicio->format('d/m/Y') }}<br>
                                    <strong class="text-ifg-700">{{ $evento->data_inicio->format('H:i') }}</strong>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-sans text-gray-900">{{ $evento->titulo }}</p>
                                    <p class="mt-0.5 flex items-center gap-2 text-[12px] text-gray-500">
                                    <span>{{ $evento->local ?: 'Local a definir' }}</span>
                                    <span class="inline-block rounded-md border px-1.5 py-0.5 text-[9px] font-medium {{ $this->statusClasses($evento->status) }}">{{ $this->statusLabel($evento->status) }}</span>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 sm:justify-end">
                                    <span class="text-[10px] text-gray-400">{{ $evento->responsavel ?: '—' }}</span>
                                    <button type="button" wire:click="edit({{ $evento->id }})" class="rounded-md border border-gray-200 px-2 py-1 text-[10px] font-medium text-gray-600 transition hover:bg-gray-50">
                                    Editar
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                        </section>
                
            {{-- SESSÃO DIREITA: PANORAMA EM NÚMEROS --}}
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-900">Panorama</h2>
                    <p class="mt-1 text-xs text-gray-500">Visão geral da agenda</p>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        @foreach ([
                            [$totalEventos, 'Eventos', 'bg-emerald-50 text-emerald-700'],
                            [$categorias, 'Categorias', 'bg-blue-50 text-blue-700'],
                            [$laboratorios, 'Laboratórios', 'bg-amber-50 text-amber-700'],
                            [$responsaveis, 'Responsáveis', 'bg-purple-50 text-purple-700'],
                        ] as [$value, $label, $classes])
                            <div class="rounded-lg p-3 {{ $classes }}">
                                <strong class="font-mono text-xl">{{ $value }}</strong>
                                <p class="mt-1 text-[10px] font-medium">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                        <h3 class="text-xs font-bold text-ifg-700">Organização e transparência</h3>
                        <p class="mt-1 text-[10px] leading-relaxed text-emerald-900/70">Centralize a programação dos laboratórios e mantenha toda a comunidade acadêmica informada.</p>
                    </div>
                </section>

            </div>
        @endif

        {{-- MODAL DE FORMULÁRIO --}}
        @if ($showForm)
            <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-950/40 p-4" wire:click.self="cancel">
                <section class="my-6 max-h-[calc(100vh-3rem)] w-full max-w-3xl overflow-y-auto rounded-xl border border-gray-200 bg-white p-5 shadow-xl sm:p-6">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-ifg-600">{{ $editingId ? 'Editar evento' : 'Novo evento' }}</p>
                            <h2 class="mt-1 text-lg font-semibold text-gray-900">Informações da agenda</h2>
                        </div>
                        <button type="button" wire:click="cancel" class="rounded-lg border border-gray-200 p-2 text-gray-500 transition hover:bg-gray-50 hover:text-gray-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="save" class="grid gap-4 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Título *</label>
                            <input wire:model="titulo" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20" placeholder="Nome do evento">
                            @error('titulo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Subtítulo</label>
                            <input wire:model="subtitulo" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Tipo *</label>
                            <select wire:model="tipo" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-ifg-500">
                                <option value="inventario">Inventário</option>
                                <option value="manutencao">Manutenção</option>
                                <option value="reserva">Reserva</option>
                                <option value="treinamento">Treinamento</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Início *</label>
                            <input wire:model="data_inicio" type="datetime-local" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                            @error('data_inicio') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Fim</label>
                            <input wire:model="data_fim" type="datetime-local" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                            @error('data_fim') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Local</label>
                            <input wire:model="local" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20" placeholder="Laboratório, sala...">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Responsável</label>
                            <input wire:model="responsavel" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Status *</label>
                            <select wire:model="status" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-ifg-500">
                                <option value="em_breve">Em breve</option>
                                <option value="inscricoes_abertas">Inscrições abertas</option>
                                <option value="acontecendo">Acontecendo</option>
                                <option value="encerrado">Encerrado</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Imagem de capa</label>
                            <input wire:model="imagem_capa" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-200 bg-gray-50 text-xs file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">
                            @error('imagem_capa') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Site do evento</label>
                            <input wire:model="link_externo" type="url" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20" placeholder="https://...">
                            @error('link_externo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Participações</label>
                            <input wire:model="participacoes" type="number" min="0" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Alunos envolvidos</label>
                            <input wire:model="alunos_envolvidos" type="number" min="0" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Descrição</label>
                            <textarea wire:model="descricao" rows="4" class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-900 transition focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20" placeholder="Detalhes do evento..."></textarea>
                        </div>

                        <div class="flex justify-end gap-2 border-t border-gray-100 pt-4 md:col-span-2">
                            <button type="button" wire:click="cancel" class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                Cancelar
                            </button>
                            <button type="submit" class="rounded-lg bg-ifg-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-ifg-700">
                                {{ $editingId ? 'Atualizar evento' : 'Salvar evento' }}
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL DE CONFIRMAÇÃO DE EXCLUSÃO --}}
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
                        <button type="button" wire:click="cancelDelete" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">Cancelar</button>
                        <button type="button" wire:click="delete" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-red-700">Excluir</button>
                    </div>
                </div>
            </div>
        @endif
        <div>
            {{-- SEÇÃO DE GERENCIAMENTO DE CONQUISTAS --}}
            <div class="mt-8 border-t border-gray-200 pt-8">
                <livewire:eventos.conquista />
            </div>

        </div>



    </div>
</div>
