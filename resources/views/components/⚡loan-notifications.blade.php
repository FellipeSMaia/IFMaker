<?php

use App\Models\Emprestimo;
use App\Models\Monitor;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;

    #[Computed]
    public function pendentes()
    {
        return Emprestimo::query()
            ->with(['item', 'solicitante'])
            ->where('status', 'pendente')
            ->where('solicitante_type', Monitor::class)
            ->latest()
            ->get();
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function fechar(): void
    {
        $this->open = false;
    }
};
?>

<div class="relative" @click.outside="$wire.fechar()">
    <button
        type="button"
        wire:click="toggle"
        class="app-icon-button"
        title="Notificações de empréstimos pendentes"
        aria-label="Notificações de empréstimos pendentes"
    >
        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9a6 6 0 00-12 0v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
        </svg>

        @if ($this->pendentes->isNotEmpty())
            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold leading-none text-white ring-2 ring-white">
                {{ $this->pendentes->count() > 9 ? '9+' : $this->pendentes->count() }}
            </span>
        @endif
    </button>

    @if ($open)
        <div class="absolute right-0 top-11 z-50 w-80 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-gray-900">Solicitações pendentes</p>
                </div>
                <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700">
                    {{ $this->pendentes->count() }}
                </span>
            </div>

            <div class="max-h-72 overflow-y-auto">
                @forelse ($this->pendentes as $emprestimo)
                    <div wire:key="notificacao-emprestimo-{{ $emprestimo->id }}" class="border-b border-gray-50 px-4 py-3 last:border-0">
                        <p class="truncate text-sm font-medium text-gray-900">{{ $emprestimo->item?->nome ?? 'Item não identificado' }}</p>
                        <p class="mt-1 truncate text-xs text-gray-500">
                            {{ $emprestimo->solicitante?->nome ?? 'Monitor não identificado' }}
                            · Qtd. {{ $emprestimo->quantidade }}
                        </p>
                    </div>
                @empty
                    <div class="empty-state">Nenhuma solicitação pendente.</div>
                @endforelse
            </div>

            <div class="border-t border-gray-100 bg-gray-50 p-3">
                <a
                    href="{{ route('emprestimos.manage') }}"
                    wire:click="fechar"
                    class="flex w-full items-center justify-center rounded-lg bg-ifg-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-ifg-700"
                >
                    Ver solicitações
                </a>
            </div>
        </div>
    @endif
</div>
