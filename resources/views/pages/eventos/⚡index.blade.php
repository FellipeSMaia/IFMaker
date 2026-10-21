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

<div class="min-h-screen bg-[#f5f7f6] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-8">
        
        <section class="text-center md:text-left border-b border-slate-200 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-emerald-600">IFMAKER URUAÇU</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Mural de Conquistas & Eventos</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">Acompanhe as vitórias, treinamentos e a programação do laboratório de robótica.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row w-full md:w-auto gap-2">
                <select wire:model.live="tipo" class="w-full sm:w-40 rounded-lg border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 outline-none">
                    <option value="todos">Todos os eventos</option>
                    <option value="treinamento">Treinamentos</option>
                    <option value="reserva">Reservas</option>
                    <option value="manutencao">Manutenções</option>
                    <option value="inventario">Inventários</option>
                </select>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar no mural..." class="w-full sm:w-64 rounded-lg border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-900 placeholder:text-slate-500 focus:border-emerald-500 focus:ring-emerald-500 outline-none">
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-3">
            
 
            <div wire:poll.8s="proximaConquista" class="lg:col-span-2 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">🏆</span>
                        Conquistas Recentes
                    </h2>
                    
                    <div class="inline-flex gap-1">
                        <button wire:click="conquistaAnterior" class="p-1.5 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition">
                            &larr;
                        </button>
                        <button wire:click="proximaConquista" class="p-1.5 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition">
                            &rarr;
                        </button>
                    </div>
                </div>

                @php $conquistaAtiva = $this->conquistas[$conquistaAtivaIndex] @endphp
                <article class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md transition duration-300">
                    <div class="relative h-64 sm:h-96 w-full overflow-hidden bg-slate-900 flex items-center justify-center">
                        
                        @if($conquistaAtiva->imagem)
                            <a href="{{ $this->imagem($conquistaAtiva->imagem) }}" target="_blank" rel="noopener" class="group h-full w-full flex items-center justify-center" title="Clique para ampliar">
                                <img src="{{ $this->imagem($conquistaAtiva->imagem) }}" 
                                    alt="{{ $conquistaAtiva->titulo }}" 
                                    class="max-h-full max-w-full object-contain transition-transform duration-300 ease-in-out group-hover:scale-105">
                            </a>
                        @else
                            <div class="h-full w-full bg-emerald-900 opacity-80 flex items-center justify-center text-emerald-700 text-6xl">🏆</div>
                        @endif
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-transparent pointer-events-none"></div>
                        
                        <div class="absolute top-4 right-4 flex gap-1.5 z-10">
                            @foreach($this->conquistas as $index => $item)
                                <span class="h-2 w-2 rounded-full transition-all {{ $index === $conquistaAtivaIndex ? 'bg-emerald-400 w-4' : 'bg-white/50' }}"></span>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">Reconhecimento</span>
                            
                            @if(!empty($conquistaAtiva->link))
                                <a href="{{ $conquistaAtiva->link }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-lg bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800 transition hover:bg-emerald-200">
                                    Acessar Link ↗
                                </a>
                            @endif
                        </div>
                        
                        <h3 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $conquistaAtiva->titulo }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $conquistaAtiva->descricao }}</p>
                    </div>
                </article>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">📅</span>
                        Mural da Agenda
                    </h2>
                </div>

                <div class="space-y-4">
                    @forelse($this->eventosFuturos as $evento)
                        <article wire:key="evento-futuro-{{ $evento->id }}" class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition">
                            <div class="flex items-start justify-between gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $this->tipoLabel($evento->tipo) }}
                                </span>
                                <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase {{ $this->statusClasses($evento->status) }}">
                                    {{ $this->statusLabel($evento->status) }}
                                </span>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-900 hover:text-emerald-700 transition">{{ $evento->titulo }}</h3>
                                @if($evento->subtitulo)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $evento->subtitulo }}</p>
                                @endif
                            </div>

                            <p class="line-clamp-2 text-xs text-slate-600 leading-relaxed">{{ $evento->descricao ?: 'Não perca esta oportunidade de participar desta atividade no IFMaker.' }}</p>

                            <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-[11px] text-slate-500">
                                <div class="space-y-0.5">
                                    <p class="font-medium text-slate-700 flex items-center gap-1">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                                        {{ $evento->data_inicio->format('d/m/Y à\s H:i') }}
                                    </p>
                                    <p class="flex items-center gap-1">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                        {{ $evento->local ?: 'Local a definir' }}
                                    </p>
                                </div>
                                
                                @if($evento->link_externo)
                                    <a href="{{ $evento->link_externo }}" target="_blank" rel="noopener" class="font-semibold text-emerald-600 hover:text-emerald-800 hover:underline flex items-center gap-0.5">
                                        Site ↗
                                    </a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 bg-white py-12 text-center px-4">
                            <p class="text-xs text-slate-500">Nenhum evento agendado ou acontecendo no momento.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <section class="border-t border-slate-200 pt-8 space-y-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-slate-100 text-slate-600">📜</span>
                Histórico
            </h2>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($this->eventosPassados as $evento)
                    <article wire:key="evento-passado-{{ $evento->id }}" class="flex items-center gap-4 rounded-xl border border-slate-100 bg-white p-3 shadow-sm hover:shadow-md transition">
                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                            @if ($this->imagem($evento->imagem_capa))
                                <img src="{{ $this->imagem($evento->imagem_capa) }}" alt="{{ $evento->titulo }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center bg-emerald-50 text-[14px] font-bold text-emerald-700">IF</div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold text-emerald-600 uppercase">{{ $evento->data_inicio->format('d/m/Y') }}</p>
                            <h3 class="text-xs font-bold text-slate-900 truncate mt-0.5">{{ $evento->titulo }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $evento->descricao ?: 'Atividade concluída com sucesso.' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-slate-200 bg-white py-8 text-center">
                        <p class="text-xs text-slate-400">Nenhum evento passado registrado.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</div>