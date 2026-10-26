<?php

namespace App\Livewire\Monitores;

use App\Models\Monitor;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public Monitor $monitor;

    public string $nome = '';
    public string $matricula = '';
    public string $email = '';
    public string $senha = '';
    public bool $status = true;

    public function mount(Monitor $monitor): void
    {
        Gate::authorize('manage-monitors');

        $this->monitor = $monitor;
        $this->nome = $monitor->nome;
        $this->matricula = $monitor->matricula;
        $this->email = $monitor->email;
        $this->status = (bool) $monitor->status;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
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
            'status' => ['boolean'],
            'senha' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function save(): void
    {
        Gate::authorize('manage-monitors');

        $this->validate();

        $data = [
            'nome' => $this->nome,
            'matricula' => $this->matricula,
            'email' => $this->email,
            'status' => $this->status,
        ];

        if ($this->senha !== '') {
            $data['senha'] = Hash::make($this->senha);
        }

        $this->monitor->update($data);

        session()->flash('success', 'Perfil do monitor atualizado com sucesso.');
    }

    public function delete()
    {
        Gate::authorize('manage-monitors');

        $this->monitor->status = false;
        $this->monitor->save();
        $this->monitor->delete();

        session()->flash('success', 'Monitor excluído com sucesso.');

        return redirect()->route('monitor');
    }

    public function render(): View
    {
        return view('livewire.monitores.edit');
    }
}
