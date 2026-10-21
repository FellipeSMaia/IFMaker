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

<div class="min-h-screen bg-[#f5f7f6] px-5 py-10">
    <div class="mx-auto max-w-7xl space-y-12">

        <div>
            <section class="mb-8 flex flex-col gap-3 border-b border-gray-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-ifg-600">IFMaker</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-900">Equipamentos</h1>
                    <p class="mt-2 max-w-2xl text-sm text-gray-600">Conheça os equipamentos e recursos disponíveis no laboratório.</p>
                </div>
            </section>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($this->itens as $vitrine)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="h-48 shrink-0 bg-gray-100">
                            @if ($vitrine->imagem_path)
                                <img src="{{ url('storage/'.ltrim($vitrine->imagem_path, '/')) }}" alt="{{ $vitrine->inventario?->nome }}" class="h-full w-full object-contain p-4">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-gray-400">Imagem não cadastrada</div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-[10px] font-medium uppercase tracking-[0.16em] text-ifg-600">{{ $vitrine->inventario?->categoria }}</p>
                            <h2 class="mt-2 text-lg font-semibold text-gray-900">{{ $vitrine->inventario?->nome }}</h2>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ $vitrine->inventario?->descricao ?: 'Descrição não cadastrada.' }}</p>
                            
                            <div class="mt-auto pt-5">
                                <div class="border-t border-gray-100 pt-4">
                                    <h3 class="text-xs font-semibold uppercase tracking-[0.14em] text-gray-500">Especificações técnicas</h3>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $vitrine->especificacoes_tecnicas ?: 'Não informado.' }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                        <h2 class="text-sm font-semibold text-gray-900">Nenhum equipamento publicado</h2>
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

        <div>
            <section class="mb-8 flex flex-col gap-3 border-b border-gray-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-ifg-600">Soluções</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-gray-900">Serviços Ofertados</h2>
                    <p class="mt-2 max-w-2xl text-sm text-gray-600">Descubra os serviços e suportes técnicos prestados pela nossa equipe.</p>
                </div>
            </section>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($this->servicos as $servico)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="h-48 shrink-0 bg-gray-100">
                            @if ($servico->imagem_path)
                                <img src="{{ url('storage/'.ltrim($servico->imagem_path, '/')) }}" alt="{{ $servico->nome }}" class="h-full w-full object-contain p-4">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-gray-400">Imagem não cadastrada</div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-[10px] font-medium uppercase tracking-[0.16em] text-ifg-600">{{ $servico->tipo }}</p>
                            <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ $servico->nome }}</h3>
                            
                            <div class="mt-auto pt-5">
                                <div class="border-t border-gray-100 pt-4">
                                    <p class="whitespace-pre-line text-sm leading-6 text-gray-700">{{ $servico->descricao ?: 'Descrição não informada.' }}</p>
                                </div>
                            </div>
                            <!-- Botão de Contato adicionado aqui -->
                            <a href="https://ig.me/m/ifmaker_uruacu" target="_blank" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center rounded-lg bg-gradient-to-r from-[#833ab4] via-[#fd1d1d] to-[#fcb045] px-4 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 shadow-sm">
                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                                </svg>
                                Entre em contato
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                        <h2 class="text-sm font-semibold text-gray-900">Nenhum serviço publicado</h2>
                        <p class="mt-1 text-sm text-gray-500">Os serviços ofertados pelo laboratório aparecerão aqui.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>