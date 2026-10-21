<?php

namespace App\Livewire;

use App\Models\Evento;
use App\Models\GaleriaFoto;
use App\Models\LinkImportante;
use App\Models\Noticia;
use App\Models\Projeto;
use Illuminate\Support\Collection;
use Livewire\Component;

class IfmakerEmAcaoIndex extends Component
{
    public ?int $fotoSelecionada = null;

    public array $videos = [
        ['titulo' => 'IFMaker em movimento', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'imagem' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg'],
        ['titulo' => 'Projetos que viram protótipos', 'url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4', 'imagem' => 'https://img.youtube.com/vi/ScMzIvxBSi4/hqdefault.jpg'],
        ['titulo' => 'Tecnologia no laboratório', 'url' => 'https://www.youtube.com/watch?v=ysz5S6PUM-U', 'imagem' => 'https://img.youtube.com/vi/ysz5S6PUM-U/hqdefault.jpg'],
    ];

    public function eventosProximos(): Collection
    {
        return Evento::query()->whereIn('status', ['inscricoes_abertas', 'em_breve', 'acontecendo'])->orderBy('data_inicio')->limit(6)->get();
    }

    public function links(): Collection
    {
        return LinkImportante::query()->latest()->get();
    }

    public function fotos(): Collection
    {
        return GaleriaFoto::with('evento')->latest('data')->limit(8)->get();
    }

    public function noticias(): Collection
    {
        return Noticia::query()->latest('data_publicacao')->limit(4)->get();
    }

    public function eventosRealizados(): Collection
    {
        return Evento::query()->where('status', 'encerrado')->orderByDesc('data_inicio')->get()->groupBy(fn (Evento $evento) => $evento->data_inicio->format('Y'));
    }

    public function projetos(): Collection
    {
        return Projeto::query()->latest()->limit(6)->get();
    }

    public function fotoAtual(): ?GaleriaFoto
    {
        return $this->fotoSelecionada ? GaleriaFoto::with('evento')->find($this->fotoSelecionada) : null;
    }

    public function abrirFoto(int $id): void
    {
        $this->fotoSelecionada = $id;
    }

    public function fecharFoto(): void
    {
        $this->fotoSelecionada = null;
    }

    public function imagem(?string $caminho, string $fallback = 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80'): string
    {
        if (! $caminho) {
            return $fallback;
        }

        return str_starts_with($caminho, 'http') ? $caminho : asset('storage/'.ltrim($caminho, '/'));
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'inscricoes_abertas' => 'Inscrições abertas',
            'em_breve' => 'Em breve',
            'acontecendo' => 'Acontecendo',
            'encerrado' => 'Encerrado',
            default => ucfirst($status),
        };
    }

    public function stats(): array
    {
        return [
            ['label' => 'Eventos', 'value' => Evento::count()],
            ['label' => 'Projetos', 'value' => Projeto::count()],
            ['label' => 'Participações', 'value' => Evento::sum('participacoes')],
            ['label' => 'Alunos envolvidos', 'value' => Evento::sum('alunos_envolvidos')],
        ];
    }

    public function render()
    {
        return view('pages.ifmaker-em-acao');
    }
}