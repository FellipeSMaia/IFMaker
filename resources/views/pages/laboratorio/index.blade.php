<?php

use App\Models\LaboratorioItem;
use App\Models\Servico;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.public')] class extends Component
{
    use WithPagination;

    public function getItensProperty()
    {
        return LaboratorioItem::query()
            ->with('inventario')
            ->whereHas('inventario', fn ($query) => $query->where('ativo', 'ativo'))
            ->latest('id')
            ->paginate(9);
    }

    public function getServicosProperty()
    {
        return Servico::latest()->get();
    }
};
?>

<div>
    <section class="relative isolate overflow-hidden bg-ifg-950">
        <img
            src="https://images.unsplash.com/photo-1581092333322-31d2fd38a35e?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;q=85&amp;w=1800"
            alt=""
            class="absolute inset-0 h-full w-full object-cover object-center opacity-40"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ifg-950 via-ifg-950/90 to-ifg-950/40"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-ifg-100 backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-ifg-300"></span>
                    Laboratório IFMaker
                </div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-5xl">Equipamentos e serviços</h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75">Conheça os equipamentos e recursos disponíveis no laboratório e os serviços prestados pela nossa equipe.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#equipamentos" class="inline-flex items-center gap-2 rounded-lg bg-ifg-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-black/15 transition hover:bg-ifg-400">Ver equipamentos</a>
                    <a href="#servicos" class="rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">Serviços ofertados</a>
                </div>
            </div>
        </div>
    </section>

    <section id="equipamentos" class="scroll-mt-24 py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">IFMaker</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Equipamentos</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-500">Conheça os equipamentos e recursos disponíveis no laboratório.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($this->itens as $vitrine)
                    <article wire:key="vitrine-{{ $vitrine->id }}" class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-gray-100">
                            @if ($vitrine->imagem_path)
                                <img src="{{ url('storage/'.ltrim($vitrine->imagem_path, '/')) }}" alt="{{ $vitrine->inventario?->nome }}" class="h-full w-full object-contain p-4 transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-gray-400">Imagem não cadastrada</div>
                            @endif
                            @if ($vitrine->inventario?->categoria)
                                <span class="absolute bottom-4 left-4 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold capitalize text-ifg-800 shadow-sm backdrop-blur-sm">{{ $vitrine->inventario->categoria }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold leading-snug text-gray-950">{{ $vitrine->inventario?->nome }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $vitrine->inventario?->descricao ?: 'Descrição não cadastrada.' }}</p>

                            <div class="mt-auto pt-5">
                                <div class="border-t border-gray-100 pt-4">
                                    <h4 class="text-[11px] font-bold uppercase tracking-[0.16em] text-ifg-700">Especificações técnicas</h4>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600">{{ $vitrine->especificacoes_tecnicas ?: 'Não informado.' }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                        <h3 class="text-sm font-semibold text-gray-900">Nenhum equipamento publicado</h3>
                        <p class="mt-1 text-sm text-gray-500">A vitrine será preenchida quando houver equipamentos cadastrados para exibição.</p>
                    </div>
                @endforelse
            </div>

            @if ($this->itens->hasPages())
                <div class="mt-8 rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm">
                    {{ $this->itens->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </section>

    <section id="servicos" class="scroll-mt-20 border-y border-gray-200 bg-white py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-ifg-700">Soluções</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl">Serviços Ofertados</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-500">Descubra os serviços e suportes técnicos prestados pela nossa equipe.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($this->servicos as $servico)
                    <article wire:key="servico-{{ $servico->id }}" class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-gray-100">
                            @if ($servico->imagem_path)
                                <img src="{{ url('storage/'.ltrim($servico->imagem_path, '/')) }}" alt="{{ $servico->nome }}" class="h-full w-full object-contain p-4 transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-gray-400">Imagem não cadastrada</div>
                            @endif
                            @if ($servico->tipo)
                                <span class="absolute bottom-4 left-4 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-ifg-800 shadow-sm backdrop-blur-sm">{{ $servico->tipo }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold leading-snug text-gray-950">{{ $servico->nome }}</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-500">{{ $servico->descricao ?: 'Descrição não informada.' }}</p>

                            <div class="mt-auto pt-5">
                                <a href="https://ig.me/m/ifmaker_uruacu" target="_blank" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-ifg-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ifg-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" /></svg>
                                    Entre em contato
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                        <h3 class="text-sm font-semibold text-gray-900">Nenhum serviço publicado</h3>
                        <p class="mt-1 text-sm text-gray-500">Os serviços ofertados pelo laboratório aparecerão aqui.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
