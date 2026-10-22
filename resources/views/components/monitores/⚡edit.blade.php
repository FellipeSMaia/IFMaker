<?php

use App\Models\Monitor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public Monitor $monitor;

    public string $nome = '';
    public string $matricula = '';
    public string $email = '';
    public string $senha = '';
    public bool $status = true;

    public function mount(Monitor $monitor): void
    {
        $this->monitor = $monitor;
        $this->nome = $monitor->nome;
        $this->matricula = $monitor->matricula;
        $this->email = $monitor->email;
        $this->status = (bool) $monitor->status;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'matricula' => [
                'required',
                'string',
                'max:255',
                Rule::unique('monitores', 'matricula')->ignore($this->monitor->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('monitores', 'email')->ignore($this->monitor->id),
            ],
            'status' => 'boolean',
            'senha' => 'nullable|string|min:8',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $this->monitor->update([
            'nome' => $this->nome,
            'matricula' => $this->matricula,
            'email' => $this->email,
            'status' => $this->status,
            'senha' => $this->senha !== '' ? Hash::make($this->senha) : $this->monitor->senha,
        ]);

        session()->flash('success', 'Perfil do monitor atualizado com sucesso.');
    }

    public function delete()
    {
        $this->monitor->delete();

        session()->flash('success', 'Monitor excluído com sucesso.');

        return redirect()->route('monitor');
    }

 
};
?>

@php
    $iniciais = collect(preg_split('/\s+/', trim(preg_replace('/^(Prof\.|Dr\.|Téc\.|Monitor)\s+/iu', '', $monitor->nome))))
        ->filter()
        ->take(2)
        ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
        ->implode('');
@endphp

<div class="page-stack-sm">
    <div class="page-actions">
        <div class="flex min-w-0 items-center gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ifg-600 text-sm font-semibold text-white">
                {{ $iniciais }}
            </div>
            <div class="min-w-0">
                <h2 class="truncate text-base font-semibold text-gray-900">{{ $monitor->nome }}</h2>
                <p class="mt-0.5 truncate text-xs text-gray-500">{{ $monitor->email }}</p>
            </div>
            <span @class([
                'status-badge',
                'bg-emerald-100 text-emerald-800' => $monitor->status,
                'bg-gray-100 text-gray-700' => ! $monitor->status,
            ])>
                {{ $monitor->status ? 'Ativo' : 'Inativo' }}
            </span>
        </div>
        <a href="{{ route('monitor') }}" class="secondary-button">
            Voltar para monitores
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="card">
        <div class="card-heading">
            <div class="flex items-center gap-2.5">
                <div class="card-icon">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <div class="card-title">Perfil do monitor</div>
                    <div class="card-subtitle">Atualize os dados de identificação e acesso</div>
                </div>
            </div>
        </div>

        <form wire:submit.prevent="save" class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="nome" class="form-label">Nome</label>
                <input id="nome" type="text" wire:model.defer="nome" class="form-input">
                @error('nome')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="matricula" class="form-label">Matrícula</label>
                <input id="matricula" type="text" wire:model.defer="matricula" class="form-input font-mono">
                @error('matricula')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="form-label">E-mail</label>
                <input id="email" type="email" wire:model.defer="email" class="form-input">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="senha" class="form-label">Nova senha</label>
                <input id="senha" type="password" wire:model.defer="senha" class="form-input" placeholder="Deixe em branco para manter a senha atual">
                @error('senha')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="form-label">Status</label>
                <select id="status" wire:model.defer="status" class="form-input">
                    <option value="1">Ativo</option>
                    <option value="0">Inativo</option>
                </select>
                @error('status')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions md:col-span-2 sm:justify-between">
                <button type="button" wire:click="delete" wire:confirm="Tem certeza que deseja apagar este monitor?" class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3.5 py-1.5 text-sm font-medium text-red-700 transition-colors hover:bg-red-100">
                    Excluir monitor
                </button>

                <button type="submit" class="primary-button">
                    Salvar alterações
                </button>
            </div>
        </form>
    </section>
</div>
