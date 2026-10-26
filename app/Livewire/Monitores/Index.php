<?php

namespace App\Livewire\Monitores;

use App\Models\Monitor;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Index extends Component
{
    public function mount(): void
    {
        Gate::authorize('manage-monitors');
    }

    public function toggleStatus(int $id): void
    {
        Gate::authorize('manage-monitors');

        $monitor = Monitor::query()->findOrFail($id);
        $monitor->status = ! $monitor->status;
        $monitor->save();

        session()->flash('success', 'Status do monitor atualizado com sucesso.');
    }

    public function delete(int $id): void
    {
        Gate::authorize('manage-monitors');

        $monitor = Monitor::query()->findOrFail($id);
        $monitor->status = false;
        $monitor->save();
        $monitor->delete();

        session()->flash('success', 'Monitor excluído com sucesso.');
    }

    public function render(): View
    {
        return view('livewire.monitores.index', [
            'monitores' => Monitor::query()->orderBy('nome')->get(),
        ]);
    }
}
