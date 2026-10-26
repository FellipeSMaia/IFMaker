<div class="page-stack-sm">
    <div class="page-actions">
        <div>
            <h2 class="text-base font-semibold text-gray-900">Novo monitor</h2>
            <p class="mt-0.5 text-xs text-gray-500">Cadastre um monitor com acesso ao painel do laboratório.</p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                </div>
                <div>
                    <div class="card-title">Dados do monitor</div>
                    <div class="card-subtitle">Informações de identificação e acesso</div>
                </div>
            </div>
        </div>

        <form wire:submit="save" class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="nome" class="form-label">Nome</label>
                <input id="nome" type="text" wire:model="nome" class="form-input">
                @error('nome')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="matricula" class="form-label">Matrícula</label>
                <input id="matricula" type="text" wire:model="matricula" class="form-input font-mono">
                @error('matricula')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="form-label">E-mail</label>
                <input id="email" type="email" wire:model="email" class="form-input">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="senha" class="form-label">Senha</label>
                <input id="senha" type="password" wire:model="senha" class="form-input">
                @error('senha')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="form-label">Status</label>
                <select id="status" wire:model="status" class="form-input">
                    <option value="1">Ativo</option>
                    <option value="0">Inativo</option>
                </select>
                @error('status')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions md:col-span-2">
                <a href="{{ route('monitor') }}" class="secondary-button">Cancelar</a>
                <button type="submit" class="primary-button">
                    Cadastrar monitor
                </button>
            </div>
        </form>
    </section>
</div>
