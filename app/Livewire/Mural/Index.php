<?php

namespace App\Livewire\Mural;

use App\Models\Conquista;
use App\Models\Evento;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';
    public string $tipo = 'todos';
    public int $conquistaAtivaIndex = 0;

    public function getConquistasProperty(): Collection
    {
        $conquistas = Conquista::latest()->get();

        return $conquistas->isNotEmpty() ? $conquistas : collect([
            (object) [
                'titulo' => 'Bem-vindo ao IFMaker',
                'descricao' => 'Nossas conquistas aparecerão aqui em breve.',
                'imagem' => null,
            ],
        ]);
    }

    public function proximaConquista(): void
    {
        $total = count($this->conquistas);
        $this->conquistaAtivaIndex = ($this->conquistaAtivaIndex + 1) % $total;
    }

    public function conquistaAnterior(): void
    {
        $total = count($this->conquistas);
        $this->conquistaAtivaIndex = ($this->conquistaAtivaIndex - 1 + $total) % $total;
    }

    public function getEventosFuturosProperty()
    {
        return Evento::query()
            ->whereIn('status', ['inscricoes_abertas', 'em_breve', 'acontecendo'])
            ->when(trim($this->search) !== '', function ($query): void {
                $termo = '%' . trim($this->search) . '%';
                $query->where(function ($query) use ($termo): void {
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
        if (! $caminho) {
            return null;
        }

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

    public function render(): View
    {
        return view('livewire.mural.index');
    }
}
