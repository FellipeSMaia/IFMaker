<?php

namespace App\Livewire\Dashboard;

use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class Index extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $stats = [];

    /** @var array<int, array<string, mixed>> */
    public array $inventoryStatus = [];

    /** @var array<int, array<string, mixed>> */
    public array $categories = [];

    /** @var Collection<int, Emprestimo> */
    public Collection $recentLoans;

    /** @var Collection<int, Evento> */
    public Collection $upcomingEvents;

    /** @var array<int, array<string, mixed>> */
    public array $recentActivity = [];

    public function __construct()
    {
        $this->recentLoans = new Collection();
        $this->upcomingEvents = new Collection();
    }

    public function mount(): void
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData(): void
    {
        $totalItems = (int) Item::query()->sum('quantidade');
        $availableItems = (int) Item::query()->where('disponibilidade', 'disponivel')->sum('quantidade');

        $activeLoans = Emprestimo::query()
            ->whereIn('status', ['pendente', 'aprovado'])
            ->where(function ($query): void {
                $query->whereNull('data_devolucao')->orWhere('data_devolucao', '>=', now());
            })
            ->count();

        $overdueLoans = Emprestimo::query()
            ->whereNotIn('status', ['devolvido', 'negado'])
            ->whereNotNull('data_devolucao')
            ->where('data_devolucao', '<', now())
            ->count();

        $this->stats = [
            [
                'label' => 'Total de Equipamentos',
                'value' => $totalItems,
                'sub' => "{$availableItems} disponíveis",
                'icon' => 'box',
                'color' => 'bg-emerald-100 text-emerald-700',
            ],
            [
                'label' => 'Empréstimos Ativos',
                'value' => $activeLoans,
                'sub' => $overdueLoans > 0 ? "{$overdueLoans} em atraso" : 'Todos no prazo',
                'icon' => 'arrows',
                'color' => $overdueLoans > 0 ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600',
            ],
            [
                'label' => 'Usuários Ativos',
                'value' => User::query()->whereNotNull('email_verified_at')->count() + Monitor::query()->where('status', true)->count(),
                'sub' => (User::query()->count() + Monitor::query()->count()).' cadastrados',
                'icon' => 'users',
                'color' => 'bg-purple-100 text-purple-700',
            ],
            [
                'label' => 'Eventos Programados',
                'value' => Evento::query()->where('data_inicio', '>=', now())->where('status', '!=', 'encerrado')->count(),
                'sub' => 'Próximos 30 dias',
                'icon' => 'calendar',
                'color' => 'bg-amber-100 text-amber-700',
            ],
        ];

        $this->inventoryStatus = [
            [
                'label' => 'Disponível',
                'count' => Item::query()->where('disponibilidade', 'disponivel')->count(),
                'color' => 'bg-emerald-500',
            ],
            [
                'label' => 'Em Uso',
                'count' => Item::query()->where('disponibilidade', 'exclusivo para uso local')->count(),
                'color' => 'bg-blue-500',
            ],
            [
                'label' => 'Manutenção',
                'count' => Item::query()->where('ativo', 'manutenção')->count(),
                'color' => 'bg-amber-500',
            ],
        ];

        $maxCategory = max(1, (int) Item::query()
            ->selectRaw('SUM(quantidade) as total')
            ->groupBy('categoria')
            ->orderByRaw('SUM(quantidade) DESC')
            ->value('total'));

        $this->categories = Item::query()
            ->selectRaw('categoria as label, SUM(quantidade) as value')
            ->groupBy('categoria')
            ->orderByRaw('SUM(quantidade) DESC')
            ->limit(5)
            ->get()
            ->map(fn ($category): array => [
                'label' => ucfirst((string) ($category->label ?? $category->categoria ?? '')),
                'value' => (int) ($category->value ?? 0),
                'width' => min(100, (int) round(((int) ($category->value ?? 0) / $maxCategory) * 100)),
            ])
            ->all();

        $this->recentLoans = Emprestimo::query()
            ->with('item')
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
            'user' => $loan->aluno_nome ?? 'Não informado',
            'time' => $loan->created_at?->diffForHumans() ?? 'Recentemente',
            'type' => $loan->status === 'devolvido' ? 'return' : ($this->isOverdue($loan) ? 'alert' : 'loan'),
        ])->all();
    }

    public function isOverdue(?Emprestimo $loan): bool
    {
        if (! $loan || in_array($loan->status, ['devolvido', 'negado'], true)) {
            return false;
        }

        if (! $loan->data_devolucao) {
            return false;
        }

        try {
            $dataDevolucao = $loan->data_devolucao instanceof Carbon
                ? $loan->data_devolucao
                : Carbon::parse($loan->data_devolucao);

            return $dataDevolucao->isPast();
        } catch (\Throwable) {
            return false;
        }
    }

    public function loanStatusLabel(?string $status): string
    {
        return match ($status) {
            'pendente' => 'Pendente',
            'aprovado' => 'Ativo',
            'devolvido' => 'Devolvido',
            'negado' => 'Negado',
            null, '' => 'Indefinido',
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

    public function render(): View
    {
        return view('livewire.dashboard.index');
    }
}
