<?php

namespace App\Livewire\Monitores;

use App\Models\Monitor;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    public string $nome = '';
    public string $matricula = '';
    public string $email = '';
    public string $senha = '';
    public bool $status = true;

    protected function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'matricula' => ['required', 'string', 'max:255', 'unique:monitores,matricula'],
            'email' => ['required', 'email', 'max:255', 'unique:monitores,email'],
            'senha' => ['required', 'string', 'min:8'],
            'status' => ['boolean'],
        ];
    }

    public function mount(): void
    {
        Gate::authorize('manage-monitors');
    }

    public function save()
    {
        Gate::authorize('manage-monitors');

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

    public function render(): View
    {
        return view('livewire.monitores.create');
    }
}
