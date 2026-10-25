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

@php
    $statIcons = [
        'box' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'arrows' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
        'users' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'calendar' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
    ];
    $eventCardColors = [
        'manutencao' => 'border-amber-200 bg-amber-100 text-amber-800',
        'reserva' => 'border-blue-200 bg-blue-100 text-blue-800',
        'treinamento' => 'border-purple-200 bg-purple-100 text-purple-800',
        'inventario' => 'border-emerald-200 bg-emerald-100 text-emerald-800',
    ];
    $eventAccents = [
        'manutencao' => 'bg-amber-500',
        'reserva' => 'bg-blue-500',
        'treinamento' => 'bg-purple-500',
        'inventario' => 'bg-emerald-600',
    ];
    $activityDots = ['loan' => 'bg-blue-500', 'return' => 'bg-emerald-500', 'alert' => 'bg-red-500', 'user' => 'bg-purple-500', 'event' => 'bg-amber-500'];
@endphp

<div class="page-stack">
    {{-- KPIs --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['color'] }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $statIcons[$stat['icon']] ?? $statIcons['calendar'] }}" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="mb-1 text-xs font-medium text-gray-500">{{ $stat['label'] }}</div>
                    <div class="mb-1 text-2xl font-bold leading-none text-gray-900">{{ $stat['value'] }}</div>
                    <div class="text-xs text-gray-500">{{ $stat['sub'] }}</div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-4 lg:grid-cols-2 xl:grid-cols-3">
        {{-- Status do inventário --}}
        <article class="card">
            <div class="card-heading">
                <h2 class="card-title">Status do Inventário</h2>
                <a href="{{ route('inventario') }}" class="card-link">Ver tudo</a>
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
                <div class="mb-3 text-xs font-medium text-gray-500">Por Categoria</div>
                <div class="space-y-2.5">
                    @forelse ($categories as $category)
                        <div class="flex items-center gap-3">
                            <div class="w-28 shrink-0 truncate text-xs text-gray-600">{{ $category['label'] }}</div>
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $category['width'] }}%"></div>
                            </div>
                            <div class="w-6 text-right font-mono text-xs text-gray-700">{{ $category['value'] }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Nenhum item cadastrado.</p>
                    @endforelse
                </div>
            </div>
        </article>

        {{-- Empréstimos recentes --}}
        <article class="card">
            <div class="card-heading">
                <h2 class="card-title">Empréstimos Recentes</h2>
                <a href="{{ route('emprestimos') }}" class="card-link">Ver tudo</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentLoans as $loan)
                    @php($overdue = $this->isOverdue($loan))
                    <div class="flex items-start gap-3 border-b border-gray-50 py-2 last:border-0">
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-xs font-medium text-gray-900">{{ $loan->item?->nome ?? 'Item removido' }}</div>
                            <div class="mt-0.5 truncate text-xs text-gray-500">{{ $loan->aluno_nome }}</div>
                            <div class="mt-0.5 font-mono text-xs text-gray-400">Vence: {{ $loan->data_devolucao?->format('d/m/Y') ?? 'A definir' }}</div>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-0.5 text-xs font-medium {{ $overdue ? 'bg-red-100 text-red-700' : ($loan->status === 'devolvido' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800') }}">{{ $overdue ? 'Atrasado' : $this->loanStatusLabel($loan->status) }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-gray-400">Nenhum empréstimo registrado.</p>
                @endforelse
            </div>
        </article>

        {{-- Atividade recente --}}
        <article class="card lg:col-span-2 xl:col-span-1">
            <div class="card-heading">
                <h2 class="card-title">Atividade Recente</h2>
            </div>
            <div class="space-y-4">
                @forelse ($recentActivity as $index => $activity)
                    <div class="flex gap-3">
                        <div class="flex shrink-0 flex-col items-center">
                            <div class="mt-1.5 h-2 w-2 rounded-full {{ $activityDots[$activity['type']] ?? 'bg-purple-500' }}"></div>
                            @if ($index < count($recentActivity) - 1)
                                <div class="mt-1 w-px flex-1 bg-gray-100"></div>
                            @endif
                        </div>
                        <div class="min-w-0 pb-3">
                            <div class="text-xs leading-snug text-gray-800">{{ $activity['text'] }}</div>
                            <div class="mt-0.5 text-xs text-gray-500">{{ $activity['user'] }} · {{ $activity['time'] }}</div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-gray-400">Sem atividade recente.</p>
                @endforelse
            </div>
        </article>
    </section>

    {{-- Próximos eventos --}}
    <section class="card">
        <div class="card-heading">
            <h2 class="card-title">Próximos Eventos</h2>
            <a href="{{ route('eventos.manage') }}" class="card-link">Ver calendário</a>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($upcomingEvents as $event)
                <article class="rounded-lg border p-3.5 {{ $eventCardColors[$event->tipo] ?? $eventCardColors['inventario'] }}">
                    <div class="mb-2 flex items-center gap-2">
                        <div class="h-1.5 w-1.5 rounded-full {{ $eventAccents[$event->tipo] ?? $eventAccents['inventario'] }}"></div>
                        <span class="text-xs font-semibold">{{ $this->eventTypeLabel($event->tipo) }}</span>
                    </div>
                    <div class="mb-1 text-sm font-medium leading-snug text-gray-900">{{ $event->titulo }}</div>
                    <div class="text-xs opacity-80">{{ $event->data_inicio->format('d/m/Y \à\s H:i') }}</div>
                    <div class="mt-0.5 text-xs opacity-70">{{ $event->local ?: 'Local a definir' }}</div>
                </article>
            @empty
                <p class="col-span-full py-6 text-center text-xs text-gray-400">Nenhum evento programado.</p>
            @endforelse
        </div>
    </section>
</div>
