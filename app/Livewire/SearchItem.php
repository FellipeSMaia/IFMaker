<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class SearchItem extends Component
{
    public string $search = '';

    public string $itensCount = '';

    public function updatedSearch(): void
    {
        $this->dispatch('search-updated', search: $this->search);
    }

    public function render(): View
    {
        return view('livewire.search-item');
    }
}
