<?php

namespace App\Livewire;

use App\Models\Evento;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Conquista;


new #[Layout('layouts.public')] class extends Component
{
    public string $search = '';
    public string $tipo = 'todos';
    public int $conquistaAtivaIndex = 0;

    public function getConquistasProperty()
    {
        $conquistas = Conquista::latest()->get();
        
        return $conquistas->isNotEmpty() ? $conquistas : collect([
            (object) [
                'titulo' => 'Bem-vindo ao IFMaker',
                'descricao' => 'Nossas conquistas aparecerão aqui em breve.',
                'imagem' => null
            ]
        ]);
    }

    public function proximaConquista()
    {
        $total = count($this->conquistas);
        $this->conquistaAtivaIndex = ($this->conquistaAtivaIndex + 1) % $total;
    }

    public function conquistaAnterior()
    {
        $total = count($this->conquistas);
        $this->conquistaAtivaIndex = ($this->conquistaAtivaIndex - 1 + $total) % $total;
    }

    public function getEventosFuturosProperty()
    {
        return Evento::query()
          
            ->whereIn('status', ['inscricoes_abertas', 'em_breve', 'acontecendo'])
            ->when(trim($this->search) !== '', function ($query) {
                $termo = '%' . trim($this->search) . '%';
                $query->where(function ($query) use ($termo) {
                    $query->where('titulo', 'like', $termo)
                        ->orWhere('local', 'like', $termo)
                        ->orWhere('descricao', 'like', $termo);
                });
            })
            ->when($this->tipo !== 'todos', fn ($query) => $query->where('tipo', $this->tipo))
            ->orderBy('data_inicio')
            ->take(4)
            ->get();
    }

    public function getEventosPassadosProperty()
    {
        return Evento::query()
            ->where('status', 'encerrado')
            ->orderByDesc('data_inicio')
            ->take(3)
            ->get();
    }

    public function imagem(?string $caminho): ?string
    {
        if (!$caminho) return null;
        
        if (str_starts_with($caminho, 'http')) {
            return $caminho;
        }

        return asset('storage/' . $caminho);
    }

    public function tipoLabel(?string $tipo): string
    {
        return match ($tipo) {
            'inventario' => 'Inventário',
            'manutencao' => 'Manutenção',
            'reserva' => 'Reserva',
            'treinamento' => 'Treinamento',
            default => 'Evento',
        };
    }

    public function statusClasses(string $status): string
    {
        return match ($status) {
            'inscricoes_abertas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'em_breve' => 'bg-blue-50 text-blue-700 border-blue-200',
            'acontecendo' => 'bg-amber-50 text-amber-700 border-amber-200',
            'encerrado' => 'bg-slate-100 text-slate-500 border-slate-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'inscricoes_abertas' => 'Inscrições abertas',
            'em_breve' => 'Em breve',
            'acontecendo' => 'Acontecendo agora',
            'encerrado' => 'Encerrado',
            default => str_replace('_', ' ', ucfirst($status)),
        };
    }
};
?>

@php
    $imagemPadrao = 'https://images.unsplash.com/photo-1581092333322-31d2fd38a35e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=85&w=1400';
    $meses = ['01' => 'JAN', '02' => 'FEV', '03' => 'MAR', '04' => 'ABR', '05' => 'MAI', '06' => 'JUN', '07' => 'JUL', '08' => 'AGO', '09' => 'SET', '10' => 'OUT', '11' => 'NOV', '12' => 'DEZ'];
    $eventosFuturos = $this->eventosFuturos;
    $destaque = $eventosFuturos->first();
    $demaisEventos = $eventosFuturos->slice(1);
@endphp

<div>
    <section class="relative isolate overflow-hidden bg-ifg-950">
        <img
            src="{{ $imagemPadrao }}"
            alt="Estudantes desenvolvendo um projeto colaborativo de tecnologia"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-55"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ifg-950 via-ifg-950/90 to-ifg-950/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ifg-950/80 via-transparent to-transparent"></div>

        <div class="relative mx-auto flex min-h-[480px] max-w-7xl items-end px-5 pb-16 pt-24 lg:px-8 lg:pb-20">
            <div class="max-w-3xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-ifg-100 backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-ifg-300"></span>
                    IFMaker Uruaçu
                </div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Mural de Conquistas &amp; Eventos
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">
                    Acompanhe as vitórias, treinamentos e a programação do laboratório de robótica.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#proximos" class="inline-flex items-center gap-2 rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-black/15 transition hover:bg-ifg-400">
                        Ver próximos eventos
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" /></svg>
                    </a>
                    <a href="#conquistas" class="rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">Ver conquistas</a>
                </div>
            </div>
        </div>
        <a href="https://unsplash.com/@thisisengineering" target="_blank" rel="noreferrer" class="absolute bottom-5 right-6 text-[10px] text-white/45 transition hover:text-white/80">Foto: ThisisEngineering / Unsplash</a>
    </section>

    {{-- Próximos eventos --}}
    <section id="proximos" class="scroll-mt-24 py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">Reserve na agenda</span>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Próximos eventos</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-gray-500">Atividades abertas para estudantes, servidores e toda a comunidade.</p>
                </div>

                <div class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">
                    <select wire:model.live="tipo" aria-label="Filtrar por tipo de evento" class="w-full rounded-lg border-gray-200 bg-white px-3 py-2.5 text-xs font-medium text-gray-700 focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20 sm:w-44">
                        <option value="todos">Todos os eventos</option>
                        <option value="treinamento">Treinamentos</option>
                        <option value="reserva">Reservas</option>
                        <option value="manutencao">Manutenções</option>
                        <option value="inventario">Inventários</option>
                    </select>
                    <label class="relative w-full sm:w-64">
                        <span class="sr-only">Buscar no mural</span>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar no mural..." class="w-full rounded-lg border-gray-200 bg-white py-2.5 pl-9 pr-3 text-xs text-gray-900 placeholder:text-gray-400 focus:border-ifg-500 focus:ring-2 focus:ring-ifg-500/20">
                    </label>
                </div>
            </div>

            @if ($destaque)
                <div @class(['grid gap-5', 'lg:grid-cols-[1.4fr_.6fr]' => $demaisEventos->isNotEmpty()])>
                    <article wire:key="evento-destaque-{{ $destaque->id }}" class="group relative min-h-[460px] overflow-hidden rounded-3xl bg-ifg-950 shadow-sm">
                        <img src="{{ $this->imagem($destaque->imagem_capa) ?? $imagemPadrao }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-65 transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-ifg-950 via-ifg-950/55 to-transparent"></div>
                        <div class="relative flex h-full min-h-[460px] flex-col justify-between p-6 sm:p-8">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex flex-wrap gap-2">
                                    <span class="rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur-md">{{ $this->tipoLabel($destaque->tipo) }}</span>
                                    <span class="rounded-full border px-3 py-1.5 text-xs font-semibold {{ $this->statusClasses($destaque->status) }}">{{ $this->statusLabel($destaque->status) }}</span>
                                </div>
                                <div class="rounded-2xl bg-white p-3 text-center shadow-lg">
                                    <strong class="block font-mono text-2xl leading-none text-ifg-800">{{ $destaque->data_inicio->format('d') }}</strong>
                                    <span class="mt-1 block text-[10px] font-bold tracking-widest text-ifg-700">{{ $meses[$destaque->data_inicio->format('m')] }}</span>
                                </div>
                            </div>
                            <div class="max-w-2xl text-white">
                                <div class="mb-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-white/70">
                                    <span>{{ $destaque->data_inicio->format('d/m/Y \à\s H:i') }}</span>
                                    <span>{{ $destaque->local ?: 'Local a definir' }}</span>
                                </div>
                                <h3 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $destaque->titulo }}</h3>
                                @if ($destaque->subtitulo)
                                    <p class="mt-1 text-sm font-medium text-ifg-100">{{ $destaque->subtitulo }}</p>
                                @endif
                                <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/70">{{ $destaque->descricao ?: 'Não perca esta oportunidade de participar desta atividade no IFMaker.' }}</p>
                                @if ($destaque->link_externo)
                                    <a href="{{ $destaque->link_externo }}" target="_blank" rel="noreferrer" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-ifg-800 transition hover:bg-ifg-50">
                                        Ver evento e participar
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5H19.5V10.5M19 5 10 14M19.5 13.5v4.25A1.75 1.75 0 0 1 17.75 19.5H6.25A1.75 1.75 0 0 1 4.5 17.75V6.25A1.75 1.75 0 0 1 6.25 4.5h4.25" /></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>

                    @if ($demaisEventos->isNotEmpty())
                        <div class="grid content-start gap-5">
                            @foreach ($demaisEventos as $evento)
                                <article wire:key="evento-futuro-{{ $evento->id }}" class="group flex min-h-40 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                                    <div class="relative w-28 shrink-0 overflow-hidden sm:w-36">
                                        <img src="{{ $this->imagem($evento->imagem_capa) ?? $imagemPadrao }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                                    </div>
                                    <div class="flex min-w-0 flex-1 flex-col p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <span class="text-xs font-semibold text-ifg-700">{{ $this->tipoLabel($evento->tipo) }}</span>
                                            <div class="shrink-0 text-right">
                                                <strong class="font-mono text-xl text-gray-950">{{ $evento->data_inicio->format('d') }}</strong>
                                                <span class="ml-1 text-[10px] font-bold text-gray-500">{{ $meses[$evento->data_inicio->format('m')] }}</span>
                                            </div>
                                        </div>
                                        <h3 class="mt-2 text-base font-bold leading-snug text-gray-950">{{ $evento->titulo }}</h3>
                                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-gray-500">{{ $evento->descricao ?: 'Não perca esta oportunidade de participar desta atividade no IFMaker.' }}</p>
                                        <div class="mt-auto flex items-center justify-between gap-3 pt-3">
                                            <span class="truncate text-[11px] text-gray-500">{{ $evento->data_inicio->format('H:i') }} · {{ $evento->local ?: 'Local a definir' }}</span>
                                            @if ($evento->link_externo)
                                                <a href="{{ $evento->link_externo }}" target="_blank" rel="noreferrer" class="shrink-0 text-xs font-semibold text-ifg-700 hover:text-ifg-600">Saiba mais →</a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-16 text-center text-sm text-gray-500">
                    Nenhum evento agendado ou acontecendo no momento.
                </div>
            @endif
        </div>
    </section>

    {{-- Conquistas --}}
    @php($conquistaAtiva = $this->conquistas[$conquistaAtivaIndex])
    <section id="conquistas" class="scroll-mt-20 border-y border-gray-200 bg-white py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">Reconhecimentos</span>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Conquistas Recentes</h2>
                    <p class="mt-3 text-sm leading-relaxed text-gray-500">Vitórias e reconhecimentos que transformaram curiosidade em experiências compartilhadas.</p>
                </div>
                <div class="inline-flex gap-2">
                    <button type="button" wire:click="conquistaAnterior" class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 transition hover:border-ifg-300 hover:text-ifg-700" aria-label="Conquista anterior">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button type="button" wire:click="proximaConquista" class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 transition hover:border-ifg-300 hover:text-ifg-700" aria-label="Próxima conquista">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>
            </div>

            <article wire:poll.8s="proximaConquista" class="grid overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm lg:grid-cols-[1.2fr_.8fr]">
                <div class="relative flex h-72 items-center justify-center overflow-hidden bg-ifg-950 sm:h-96">
                    @if ($conquistaAtiva->imagem)
                        <a href="{{ $this->imagem($conquistaAtiva->imagem) }}" target="_blank" rel="noopener" class="group flex h-full w-full items-center justify-center" title="Clique para ampliar">
                            <img src="{{ $this->imagem($conquistaAtiva->imagem) }}" alt="{{ $conquistaAtiva->titulo }}" class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-105">
                        </a>
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-ifg-800 to-ifg-950 text-ifg-300">
                            <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" /></svg>
                        </div>
                    @endif
                    <div class="absolute right-4 top-4 z-10 flex gap-1.5">
                        @foreach ($this->conquistas as $index => $item)
                            <span class="h-2 rounded-full transition-all {{ $index === $conquistaAtivaIndex ? 'w-5 bg-ifg-300' : 'w-2 bg-white/50' }}"></span>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <span class="w-fit rounded-full bg-ifg-50 px-3 py-1 text-[11px] font-semibold text-ifg-800">Reconhecimento</span>
                    <h3 class="mt-4 text-2xl font-bold leading-snug tracking-tight text-gray-950">{{ $conquistaAtiva->titulo }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-gray-500">{{ $conquistaAtiva->descricao }}</p>
                    @if (! empty($conquistaAtiva->link))
                        <a href="{{ $conquistaAtiva->link }}" target="_blank" rel="noopener" class="mt-6 inline-flex w-fit items-center gap-2 rounded-lg bg-ifg-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ifg-600">
                            Acessar link
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5H19.5V10.5M19 5 10 14M19.5 13.5v4.25A1.75 1.75 0 0 1 17.75 19.5H6.25A1.75 1.75 0 0 1 4.5 17.75V6.25A1.75 1.75 0 0 1 6.25 4.5h4.25" /></svg>
                        </a>
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- Histórico --}}
    <section id="historico" class="scroll-mt-20 py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">Memórias do IFMaker</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">O que já aconteceu por aqui</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-500">Relembre encontros, oficinas e projetos que transformaram curiosidade em experiências compartilhadas.</p>
            </div>

            <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($this->eventosPassados as $evento)
                    <article wire:key="evento-passado-{{ $evento->id }}" class="group">
                        <div class="overflow-hidden rounded-2xl bg-gray-100">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <img src="{{ $this->imagem($evento->imagem_capa) ?? $imagemPadrao }}" alt="{{ $evento->titulo }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent opacity-70"></div>
                                <span class="absolute bottom-4 left-4 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-ifg-800 backdrop-blur-sm">{{ $this->tipoLabel($evento->tipo) }}</span>
                            </div>
                        </div>
                        <div class="px-1 pt-5">
                            <div class="font-mono text-[11px] font-medium uppercase tracking-wide text-ifg-700">{{ $evento->data_inicio->format('d/m/Y') }}</div>
                            <h3 class="mt-2 text-lg font-bold leading-snug text-gray-950 transition group-hover:text-ifg-700">{{ $evento->titulo }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $evento->descricao ?: 'Atividade concluída com sucesso.' }}</p>
                            @if ($evento->link_externo)
                                <a href="{{ $evento->link_externo }}" target="_blank" rel="noreferrer" class="mt-4 inline-block text-xs font-semibold text-ifg-700">Ver registro completo →</a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 py-16 text-center text-sm text-gray-500">Nenhum evento passado registrado.</div>
                @endforelse
            </div>
        </div>
    </section>
</div>
