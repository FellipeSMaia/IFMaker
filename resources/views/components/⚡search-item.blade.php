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

<label class="app-search">
    <span class="sr-only">Buscar item por nome ou patrimônio</span>
    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
    <input
        id="inventory-search"
        type="search"
        wire:model.live.debounce.300ms="search"
        placeholder="Buscar..."
        class="app-search-input"
    />
</label>
