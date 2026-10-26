<div class="page-stack-sm">
    <div class="page-actions">
        <div class="text-sm text-gray-500">
            {{ $monitores->count() }} {{ $monitores->count() === 1 ? 'monitor encontrado' : 'monitores encontrados' }}
        </div>
        <a href="{{ route('monitor.create') }}" class="primary-button">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Novo Monitor
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-3">
        @forelse ($monitores as $monitor)
            @php
                $iniciais = collect(preg_split('/\s+/', trim(preg_replace('/^(Prof\.|Dr\.|Téc\.|Monitor)\s+/iu', '', $monitor->nome))))
                    ->filter()
                    ->take(2)
                    ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
                    ->implode('');
            @endphp
            <div wire:key="monitor-{{ $monitor->id }}" class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 transition-shadow hover:shadow-sm">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ifg-600 text-sm font-semibold text-white">
                    {{ $iniciais }}
                </div>
                <div class="min-w-0 flex-1">
                    <a href="{{ route('monitores.show', $monitor) }}" class="block truncate text-sm font-semibold text-gray-900 hover:text-ifg-700">
                        {{ $monitor->nome }}
                    </a>
                    <div class="mt-0.5 truncate text-xs text-gray-500">{{ $monitor->email }}</div>
                </div>
                <div class="hidden w-48 shrink-0 font-mono text-xs text-gray-500 md:block">
                    Matrícula: {{ $monitor->matricula }}
                </div>
                <span class="status-badge bg-blue-100 text-blue-800">Monitor</span>
                <a href="{{ route('monitores.show', $monitor) }}" class="secondary-button hidden px-3 text-xs lg:inline-flex">
                    Ver perfil
                </a>
                <span
                    @class([
                        'h-2 w-2 shrink-0 rounded-full',
                        'bg-emerald-400' => $monitor->status,
                        'bg-gray-300' => ! $monitor->status,
                    ])
                    title="{{ $monitor->status ? 'Ativo' : 'Inativo' }}"
                ></span>
            </div>
        @empty
            <div class="rounded-xl border border-gray-200 bg-white">
                <div class="empty-state">Nenhum monitor cadastrado.</div>
            </div>
        @endforelse
    </div>
</div>
