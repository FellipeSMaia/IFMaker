<?php

use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    public array $stats = [];

    public array $inventoryStatus = [];

    public array $categories = [];

    public Collection $recentLoans;

    public Collection $upcomingEvents;

    public array $recentActivity = [];

    public function mount(): void
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData(): void
    {
        $totalItems = (int) Item::sum('quantidade');
        $availableItems = (int) Item::where('disponibilidade', 'disponivel')->sum('quantidade');
        $activeLoans = Emprestimo::whereIn('status', ['pendente', 'aprovado'])
            ->where(function ($query): void {
                $query->whereNull('data_devolucao')->orWhere('data_devolucao', '>=', now());
            })
            ->count();
        $overdueLoans = Emprestimo::whereNotIn('status', ['devolvido', 'negado'])
            ->whereNotNull('data_devolucao')
            ->where('data_devolucao', '<', now())
            ->count();

        $this->stats = [
            ['label' => 'Total de Equipamentos', 'value' => $totalItems, 'sub' => "{$availableItems} disponíveis", 'icon' => 'box', 'color' => 'bg-emerald-100 text-emerald-700'],
            ['label' => 'Empréstimos Ativos', 'value' => $activeLoans, 'sub' => $overdueLoans > 0 ? "{$overdueLoans} em atraso" : 'Todos no prazo', 'icon' => 'arrows', 'color' => $overdueLoans > 0 ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600'],
            ['label' => 'Usuários Ativos', 'value' => User::whereNotNull('email_verified_at')->count() + Monitor::where('status', true)->count(), 'sub' => (User::count() + Monitor::count()).' cadastrados', 'icon' => 'users', 'color' => 'bg-purple-100 text-purple-700'],
            ['label' => 'Eventos Programados', 'value' => Evento::where('data_inicio', '>=', now())->where('status', '!=', 'encerrado')->count(), 'sub' => 'Próximos 30 dias', 'icon' => 'calendar', 'color' => 'bg-amber-100 text-amber-700'],
        ];

        $this->inventoryStatus = [
            ['label' => 'Disponível', 'count' => Item::where('disponibilidade', 'disponivel')->count(), 'color' => 'bg-emerald-500'],
            ['label' => 'Em Uso', 'count' => Item::where('disponibilidade', 'exclusivo para uso local')->count(), 'color' => 'bg-blue-500'],
            ['label' => 'Manutenção', 'count' => Item::where('ativo', 'manutenção')->count(), 'color' => 'bg-amber-500'],
        ];

        $maxCategory = max(1, (int) Item::query()->selectRaw('SUM(quantidade) as total')->groupBy('categoria')->orderByDesc('total')->value('total'));
        $this->categories = Item::query()
            ->selectRaw('categoria as label, SUM(quantidade) as value')
            ->groupBy('categoria')
            ->orderByDesc('value')
            ->limit(5)
            ->get()
            ->map(fn ($category): array => [
                'label' => ucfirst($category->label),
                'value' => (int) $category->value,
                'width' => min(100, (int) round(($category->value / $maxCategory) * 100)),
            ])
            ->all();

        $this->recentLoans = Emprestimo::with('item')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $this->upcomingEvents = Evento::query()
            ->where('data_inicio', '>=', now())
            ->where('status', '!=', 'encerrado')
            ->orderBy('data_inicio')
            ->limit(3)
            ->get();

        $this->recentActivity = $this->recentLoans->map(fn (Emprestimo $loan): array => [
            'text' => 'Empréstimo registrado — '.($loan->item?->nome ?? 'Item removido'),
            'user' => $loan->aluno_nome,
            'time' => $loan->created_at?->diffForHumans() ?? 'Recentemente',
            'type' => $loan->status === 'devolvido' ? 'return' : ($this->isOverdue($loan) ? 'alert' : 'loan'),
        ])->all();
    }

    public function isOverdue(Emprestimo $loan): bool
    {
        return $loan->status !== 'devolvido'
            && $loan->data_devolucao instanceof Carbon
            && $loan->data_devolucao->isPast();
    }

    public function loanStatusLabel(string $status): string
    {
        return match ($status) {
            'pendente' => 'Pendente',
            'aprovado' => 'Ativo',
            'devolvido' => 'Devolvido',
            'negado' => 'Negado',
            default => ucfirst($status),
        };
    }

    public function eventTypeLabel(?string $type): string
    {
        return match ($type) {
            'inventario' => 'Inventário',
            'manutencao' => 'Manutenção',
            'reserva' => 'Reserva',
            'treinamento' => 'Treinamento',
            default => 'Evento',
        };
    }

    public function eventTypeClasses(?string $type): string
    {
        return match ($type) {
            'manutencao' => 'border-amber-200 bg-amber-50 text-amber-800',
            'reserva' => 'border-blue-200 bg-blue-50 text-blue-800',
            'treinamento' => 'border-purple-200 bg-purple-50 text-purple-800',
            default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        };
    }
};
?>

<div class="min-h-screen w-full bg-[#f5f7f6] px-5 py-7 lg:px-8">
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['color'] }}">
                    @if ($stat['icon'] === 'box')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m21 8-9-5-9 5m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8M3 8v8l9 5"/></svg>
                    @elseif ($stat['icon'] === 'arrows')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 7h11m0 0-3-3m3 3-3 3M16 17H5m0 0 3 3m-3-3 3-3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @elseif ($stat['icon'] === 'users')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m9-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6.75 3v2.25M17.25 3v2.25M3 9h18m-18 0v9.75A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V9M3 9V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5V9"/></svg>
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="mb-1 text-xs font-medium text-gray-500">{{ $stat['label'] }}</p>
                    <p class="mb-1 text-2xl font-bold leading-none text-gray-900">{{ $stat['value'] }}</p>
                    <p class="text-xs text-gray-500">{{ $stat['sub'] }}</p>
                </div>
            </article>
        @endforeach
    </section>

    <section class="grid gap-4 lg:grid-cols-3">
        <article class="rounded-xl border border-gray-200 bg-white p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Status do Inventário</h2>
                <a href="{{ route('inventario') }}" class="text-xs font-medium text-ifg-600 hover:underline">Ver tudo</a>
            </div>
            <div class="mb-5 space-y-3">
                @foreach ($inventoryStatus as $status)
                    <div class="flex items-center gap-3">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $status['color'] }}"></span>
                        <span class="flex-1 text-sm text-gray-600">{{ $status['label'] }}</span>
                        <span class="font-mono text-sm font-medium text-gray-900">{{ $status['count'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-gray-100 pt-4">
                <p class="mb-3 text-xs font-medium text-gray-500">Por categoria</p>
                <div class="space-y-2.5">
                    @forelse ($categories as $category)
                        <div class="flex items-center gap-3">
                            <span class="w-28 shrink-0 truncate text-xs text-gray-600">{{ $category['label'] }}</span>
                            <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-100"><span class="block h-full rounded-full bg-emerald-500" style="width: {{ $category['width'] }}%"></span></span>
                            <span class="w-6 text-right font-mono text-xs text-gray-700">{{ $category['value'] }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Nenhum item cadastrado.</p>
                    @endforelse
                </div>
            </div>
        </article>

        <article class="rounded-xl border border-gray-200 bg-white p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Empréstimos Recentes</h2>
                <a href="{{ route('emprestimos') }}" class="text-xs font-medium text-ifg-600 hover:underline">Ver tudo</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentLoans as $loan)
                    @php($overdue = $this->isOverdue($loan))
                    <div class="flex items-start gap-3 border-b border-gray-50 py-2 last:border-0">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-medium text-gray-900">{{ $loan->item?->nome ?? 'Item removido' }}</p>
                            <p class="mt-0.5 truncate text-xs text-gray-500">{{ $loan->aluno_nome }}</p>
                            <p class="mt-0.5 font-mono text-xs text-gray-400">Devolução: {{ $loan->data_devolucao?->format('d/m/Y') ?? 'A definir' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-0.5 text-xs font-medium {{ $overdue ? 'bg-red-100 text-red-700' : ($loan->status === 'devolvido' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800') }}">{{ $overdue ? 'Atrasado' : $this->loanStatusLabel($loan->status) }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-gray-400">Nenhum empréstimo registrado.</p>
                @endforelse
            </div>
        </article>

        <article class="rounded-xl border border-gray-200 bg-white p-5">
            <div class="mb-4 flex items-center justify-between"><h2 class="text-sm font-semibold text-gray-900">Atividade Recente</h2></div>
            <div class="space-y-4">
                @forelse ($recentActivity as $index => $activity)
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center"><span class="mt-1.5 h-2 w-2 rounded-full {{ ['loan' => 'bg-blue-500', 'return' => 'bg-emerald-500', 'alert' => 'bg-red-500'][$activity['type']] ?? 'bg-purple-500' }}"></span>@if ($index < count($recentActivity) - 1)<span class="mt-1 w-px flex-1 bg-gray-100"></span>@endif</div>
                        <div class="min-w-0 pb-3"><p class="text-xs leading-snug text-gray-800">{{ $activity['text'] }}</p><p class="mt-0.5 text-xs text-gray-500">{{ $activity['user'] }} · {{ $activity['time'] }}</p></div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-gray-400">Sem atividade recente.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-5">
        <div class="mb-4 flex items-center justify-between"><h2 class="text-sm font-semibold text-gray-900">Próximos Eventos</h2><a href="{{ route('eventos.manage') }}" class="text-xs font-medium text-ifg-600 hover:underline">Ver calendário</a></div>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($upcomingEvents as $event)
                <article class="rounded-lg border p-3.5 {{ $this->eventTypeClasses($event->tipo) }}">
                    <div class="mb-2 flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-current"></span><span class="text-xs font-semibold">{{ $this->eventTypeLabel($event->tipo) }}</span></div>
                    <h3 class="mb-1 text-sm font-medium leading-snug text-gray-900">{{ $event->titulo }}</h3>
                    <p class="text-xs opacity-80">{{ $event->data_inicio->format('d/m/Y \à\s H:i') }}</p>
                    <p class="mt-0.5 text-xs opacity-70">{{ $event->local ?: 'Local a definir' }}</p>
                </article>
            @empty
                <p class="col-span-full py-6 text-center text-xs text-gray-400">Nenhum evento programado.</p>
            @endforelse
        </div>
    </section>
</div>
