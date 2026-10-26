<?php

namespace App\Http\Controllers;

use App\Models\Monitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MonitorController extends Controller
{
    /**
     * Exibe a listagem de monitores.
     */
    public function index(): View
    {
        Gate::authorize('manage-monitors');

        return view('pages.monitores.index');
    }

    /**
     * Exibe o formulário de criação de monitor.
     */
    public function create(): View
    {
        Gate::authorize('manage-monitors');

        return view('pages.monitores.create');
    }

    /**
     * Cria um novo monitor (exclusivo para administradores).
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-monitors');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'matricula' => ['required', 'string', 'max:255', 'unique:monitores,matricula'],
            'email' => ['required', 'email', 'max:255', 'unique:monitores,email'],
            'senha' => ['required', 'string', 'min:8'],
            'status' => ['nullable', 'boolean'],
        ]);

        $monitor = Monitor::create([
            'nome' => $validated['nome'],
            'matricula' => $validated['matricula'],
            'email' => $validated['email'],
            'email_verified_at' => now(),
            'senha' => Hash::make($validated['senha']),
            'status' => (bool) ($validated['status'] ?? true),
        ]);

        return redirect()
            ->route('monitores.show', $monitor)
            ->with('success', 'Monitor cadastrado com sucesso.');
    }

    /**
     * Exibe o formulário de edição/perfil de monitor.
     */
    public function edit(Monitor $monitor): View
    {
        Gate::authorize('manage-monitors');

        return view('pages.monitores.edit', compact('monitor'));
    }

    /**
     * Atualiza os dados do monitor.
     */
    public function update(Request $request, Monitor $monitor): RedirectResponse
    {
        Gate::authorize('manage-monitors');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'matricula' => ['required', 'string', 'max:255', Rule::unique('monitores', 'matricula')->ignore($monitor->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('monitores', 'email')->ignore($monitor->id)],
            'senha' => ['nullable', 'string', 'min:8'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data = [
            'nome' => $validated['nome'],
            'matricula' => $validated['matricula'],
            'email' => $validated['email'],
            'status' => (bool) ($validated['status'] ?? $monitor->status),
        ];

        if (! empty($validated['senha'])) {
            $data['senha'] = Hash::make($validated['senha']);
        }

        $monitor->update($data);

        return redirect()
            ->route('monitores.show', $monitor)
            ->with('success', 'Perfil do monitor atualizado com sucesso.');
    }

    /**
     * Remove um monitor.
     */
    public function destroy(Monitor $monitor): RedirectResponse
    {
        Gate::authorize('manage-monitors');

        $monitor->status = false;
        $monitor->save();
        $monitor->delete();

        return redirect()
            ->route('monitor')
            ->with('success', 'Monitor excluído com sucesso.');
    }
}
