<?php

namespace App\Livewire;

use App\Models\Emprestimo;
use App\Models\Monitor;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class LoanNotifications extends Component
{
    public bool $open = false;

    /**
     * @return Collection<int, Emprestimo>
     */
    #[Computed]
    public function pendentes(): Collection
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

    public function render(): View
    {
        return view('livewire.loan-notifications');
    }
}
