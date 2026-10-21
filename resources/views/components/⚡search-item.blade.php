<?php

use Livewire\Component;

new class extends Component
{
    public string $search = '';

    public string $itensCount = '';

    public function updatedSearch(): void
    {
        $this->dispatch('search-updated', search: $this->search);
    }
};
?>

<div class="w-full sm:w-56">
    <div class="relative">
        <input
            id="inventory-search"
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Buscar..."
            aria-label="Buscar item por nome ou patrimônio"
            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 pr-9 text-xs text-gray-700 placeholder:text-gray-400 outline-none transition focus:border-ifg-500 focus:bg-white focus:ring-2 focus:ring-ifg-500/20"
        />
    </div>
</div>