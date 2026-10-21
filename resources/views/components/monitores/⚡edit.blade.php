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

<div class="min-h-screen w-full bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full border-b border-slate-200 bg-white">
        <div class="bg-slate-900 px-6 py-6 text-white sm:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sky-300">Perfil</p>
                    <h1 class="mt-2 text-2xl font-bold">{{ $monitor->nome }}</h1>
                </div>

                <a href="{{ route('monitor') }}" class="inline-flex items-center justify-center rounded-full border border-slate-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">
                    Voltar para monitores
                </a>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="save" class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="nome" class="mb-2 block text-sm font-medium text-slate-700">Nome</label>
                    <input id="nome" type="text" wire:model.defer="nome" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                    @error('nome')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="matricula" class="mb-2 block text-sm font-medium text-slate-700">Matrícula</label>
                    <input id="matricula" type="text" wire:model.defer="matricula" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                    @error('matricula')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">E-mail</label>
                    <input id="email" type="email" wire:model.defer="email" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="senha" class="mb-2 block text-sm font-medium text-slate-700">Nova senha</label>
                    <input id="senha" type="password" wire:model.defer="senha" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500" placeholder="Deixe em branco para manter a senha atual">
                    @error('senha')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select id="status" wire:model.defer="status" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 flex flex-col gap-3 sm:flex-row sm:justify-between">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Salvar alterações
                    </button>

                    <button type="button" wire:click="delete" wire:confirm="Tem certeza que deseja apagar este monitor?" class="inline-flex items-center justify-center rounded-full border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                        Excluir monitor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
