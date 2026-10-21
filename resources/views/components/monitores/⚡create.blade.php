<?php

use App\Models\Monitor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public $nome = '';
    public $matricula = '';
    public $email = '';
    public $senha = '';
    public $status = true;

    protected $rules = [
        'nome' => 'required|string|max:255',
        'matricula' => ['required', 'string', 'max:255', 'unique:monitores,matricula'],
        'email' => ['required', 'email', 'max:255', 'unique:monitores,email'],
        'senha' => 'required|string|min:8',
        'status' => 'boolean',
    ];

    

    public function save()
    {
        $this->validate();

        $monitor = Monitor::create([
            'nome' => $this->nome,
            'matricula' => $this->matricula,
            'email' => $this->email,
            'email_verified_at' => now(),
            'senha' => Hash::make($this->senha),
            'status' => (bool) $this->status,
        ]);

        session()->flash('success', 'Monitor cadastrado com sucesso.');

        return redirect()->route('monitores.show', ['monitor' => $monitor]);
    }
};
?>

<div class="min-h-screen w-full bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="w-full border-b border-slate-200 bg-white p-6 sm:p-8">
        <div class="mb-6 flex items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sky-600">Cadastro</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Novo monitor</h1>
            </div>

            <a href="{{ route('monitor') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                Voltar para monitores
            </a>
        </div>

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
                <label for="senha" class="mb-2 block text-sm font-medium text-slate-700">Senha</label>
                <input id="senha" type="password" wire:model.defer="senha" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-sky-500">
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

            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Cadastrar monitor
                </button>
            </div>
        </form>
    </div>
</div>
