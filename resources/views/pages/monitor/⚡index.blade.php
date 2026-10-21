<?php

namespace App\Livewire;

use App\Models\Monitor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;


new class extends Component
{
    public $monitores;
    public $editingId = null;

    public $nome = '';
    public $matricula = '';
    public $email = '';
    public $senha = '';
    public $status = true;

    public $showForm = false;

    protected $rules = [
        'nome' => 'required|string|max:255',
        'matricula' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'status' => 'boolean',
    ];

    public function mount(): void
    {
        $this->monitores = Monitor::orderBy('nome')->get();
    }



    public function save(): void
    {
        $rules = [
            'nome' => 'required|string|max:255',
            'matricula' => [
                'required',
                'string',
                'max:255',
                Rule::unique('monitores', 'matricula')->ignore($this->editingId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('monitores', 'email')->ignore($this->editingId),
            ],
            'status' => 'boolean',
        ];

        if ($this->editingId === null) {
            $rules['senha'] = 'required|string|min:8';
        } else {
            $rules['senha'] = 'nullable|string|min:8';
        }

        $this->validate($rules);

        $data = [
            'nome' => $this->nome,
            'matricula' => $this->matricula,
            'email' => $this->email,
            'email_verified_at' => now(),
            'status' => (bool) $this->status,
        ];

        if ($this->senha !== '') {
            $data['senha'] = Hash::make($this->senha);
        }

        if ($this->editingId) {
            $monitor = Monitor::findOrFail($this->editingId);
            $monitor->update($data);
            session()->flash('success', 'Monitor atualizado com sucesso.');
        } else {
            Monitor::create($data);
            session()->flash('success', 'Monitor cadastrado com sucesso.');
        }

        $this->resetForm();
        $this->monitores = Monitor::orderBy('nome')->get();
    }

    public function edit(int $id): void
    {
        $monitor = Monitor::findOrFail($id);

        $this->editingId = $monitor->id;
        $this->nome = $monitor->nome;
        $this->matricula = $monitor->matricula;
        $this->email = $monitor->email;
        $this->status = (bool) $monitor->status;
        $this->senha = '';
        $this->showForm = true;
    }

    public function toggleStatus(int $id): void
    {
        $monitor = Monitor::findOrFail($id);
        $monitor->status = ! $monitor->status;
        $monitor->save();

        $this->monitores = Monitor::orderBy('nome')->get();
        session()->flash('success', 'Status do monitor atualizado com sucesso.');
    }

    public function delete(int $id): void
    {
        $monitor = Monitor::findOrFail($id);
        $monitor->delete();

        $this->monitores = Monitor::orderBy('nome')->get();
        if ($this->editingId === $id) {
            $this->resetForm();
        }

        session()->flash('success', 'Monitor excluído com sucesso.');
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->nome = '';
        $this->matricula = '';
        $this->email = '';
        $this->senha = '';
        $this->status = true;
        $this->showForm = false;
    }
};
?>

<div class="min-h-screen w-full bg-[#f5f7f6] px-4 py-7 sm:px-6 lg:px-8">
    <div class="w-full">
        <div class="mb-6 flex flex-col gap-4 border-b border-gray-200 bg-white p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-semibold text-gray-900">Monitores</h1>
            </div>

            <a href="{{ route('monitor.create') }}" class="inline-flex items-center justify-center rounded-lg bg-ifg-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-ifg-700">
                Cadastrar monitor
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden border-y border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-[0.16em] text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-medium">Nome</th>
                            <th class="px-5 py-4 font-medium">Matrícula</th>
                            <th class="px-5 py-4 font-medium">E-mail</th>
                            <th class="px-5 py-4 font-medium">Status</th>
                            <th class="px-5 py-4 font-medium">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($monitores as $monitor)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-5 py-4 font-medium text-gray-900">
                                    <a href="{{ route('monitores.show', $monitor) }}" class="text-ifg-600 hover:text-ifg-700 hover:underline">
                                        {{ $monitor->nome }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $monitor->matricula }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $monitor->email }}</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20' => $monitor->status,
                                        'bg-slate-100 text-slate-700 ring-slate-400/20' => ! $monitor->status,
                                    ])>
                                        {{ $monitor->status ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('monitores.show', $monitor) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-ifg-200 hover:bg-ifg-50 hover:text-ifg-700">
                                        Ver perfil
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Nenhum monitor cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
