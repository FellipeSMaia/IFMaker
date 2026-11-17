<div class="page-stack">

    {{-- Vitrine do laboratório --}}
    <div class="page-stack-sm">
        <div class="page-actions">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Gerenciamento do laboratório</h2>
                <p class="mt-0.5 text-sm text-gray-500">Itens em exposição e equipamentos disponíveis</p>
            </div>
            <button type="button" wire:click="create" class="primary-button">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Adicionar item
            </button>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        @if ($showForm)
            <section class="card">
                <div class="card-heading">
                    <div>
                        <h3 class="card-title">{{ $editingId ? 'Editar vitrine' : 'Nova vitrine' }}</h3>
                        <p class="card-subtitle mt-0.5">Dados de apresentação</p>
                    </div>
                    <button type="button" wire:click="cancel" class="secondary-button">Cancelar</button>
                </div>

                <form wire:submit.prevent="save" class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="inventario_id" class="form-label">Item do inventário</label>
                        <select id="inventario_id" wire:model="inventario_id" class="form-input">
                            <option value="">Selecione um item</option>
                            @foreach ($this->itensDisponiveis as $item)
                                <option value="{{ $item->id }}" @disabled($item->quantidade <= 0 && (int) $inventario_id !== $item->id)>
                                    {{ $item->nome }}{{ $item->patrimonio ? ' | '.$item->patrimonio : '' }}{{ $item->quantidade <= 0 ? ' (Sem estoque - Desativado)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('inventario_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="imagem" class="form-label">Imagem</label>
                        <input id="imagem" type="file" wire:model="imagem" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-600 file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">
                        @error('imagem') <p class="form-error">{{ $message }}</p> @enderror
                        @if ($imagem)
                            <img src="{{ $imagem->temporaryUrl() }}" alt="Pré-visualização" class="mt-3 h-24 w-36 rounded-lg border border-gray-200 object-cover">
                        @endif
                    </div>

                    <div class="md:col-span-2">
                        <label for="especificacoes_tecnicas" class="form-label">Especificações técnicas</label>
                        <textarea id="especificacoes_tecnicas" wire:model="especificacoes_tecnicas" rows="4" placeholder="Dimensões, capacidade, potência ou outras informações técnicas." class="form-input"></textarea>
                        @error('especificacoes_tecnicas') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-actions md:col-span-2">
                        <button type="submit" wire:loading.attr="disabled" class="primary-button py-2">Salvar na vitrine</button>
                    </div>
                </form>
            </section>
        @endif

        <div class="data-table-card">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="card-title">Itens publicados</h3>
                <span class="font-mono text-xs text-gray-400">{{ $this->vitrine->count() }} na vitrine</span>
            </div>
            <table class="data-table">
                <thead>
                    <tr><th>Item</th><th>Imagem</th><th>Especificações</th><th class="!text-right">Ações</th></tr>
                </thead>
                <tbody>
                    @forelse ($this->vitrine as $vitrine)
                        <tr wire:key="laboratorio-item-{{ $vitrine->id }}">
                            <td class="font-medium text-gray-900">{{ $vitrine->inventario?->nome ?? 'Item removido' }}</td>
                            <td>
                                @if ($vitrine->imagem_path)
                                    <img src="{{ url('storage/'.ltrim($vitrine->imagem_path, '/')) }}" alt="" class="h-12 w-16 rounded-md object-cover">
                                @else
                                    <span class="text-xs text-gray-400">Sem imagem</span>
                                @endif
                            </td>
                            <td class="max-w-md text-xs">{{ $vitrine->especificacoes_tecnicas ? Str::limit($vitrine->especificacoes_tecnicas, 100) : 'Não informado' }}</td>
                            <td>
                                <div class="flex justify-end gap-3 text-xs font-semibold">
                                    <button type="button" wire:click="edit({{ $vitrine->id }})" class="text-ifg-700 transition-colors hover:text-ifg-600">Editar</button>
                                    <button
                                        type="button"
                                        x-data
                                        @click="$dispatch('open-modal', {
                                            title: 'Remover da Vitrine',
                                            message: 'Tem certeza que deseja remover este item da vitrine?',
                                            type: 'danger',
                                            confirmText: 'Remover',
                                            cancelText: 'Cancelar',
                                            onConfirm: () => $wire.delete({{ $vitrine->id }})
                                        })"
                                        class="text-red-600 transition-colors hover:text-red-700"
                                    >Excluir</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state">Nenhum item publicado na vitrine.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Serviços ofertados --}}
    <div class="page-stack-sm border-t border-gray-200 pt-6">
        <div class="page-actions">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Serviços ofertados</h2>
                <p class="mt-0.5 text-sm text-gray-500">Gerencie os serviços e soluções prestados pelo laboratório</p>
            </div>
            <button type="button" wire:click="createServico" class="primary-button">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Adicionar serviço
            </button>
        </div>

        @if (session('success_servico'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success_servico') }}</div>
        @endif

        @if ($showServicoForm)
            <section class="card">
                <div class="card-heading">
                    <div>
                        <h3 class="card-title">{{ $editingServicoId ? 'Editar serviço' : 'Novo serviço' }}</h3>
                        <p class="card-subtitle mt-0.5">Dados do serviço</p>
                    </div>
                    <button type="button" wire:click="cancelServico" class="secondary-button">Cancelar</button>
                </div>

                <form wire:submit.prevent="saveServico" class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="servico_nome" class="form-label">Nome do serviço</label>
                        <input type="text" id="servico_nome" wire:model="servico_nome" class="form-input" placeholder="Ex: Impressão 3D">
                        @error('servico_nome') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="servico_tipo" class="form-label">Tipo de serviço</label>
                        <input type="text" id="servico_tipo" wire:model="servico_tipo" class="form-input" placeholder="Ex: Prototipagem, Análise, Corte a laser...">
                        @error('servico_tipo') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="servico_imagem" class="form-label">Imagem Ilustrativa</label>
                        <input id="servico_imagem" type="file" wire:model="servico_imagem" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-600 file:mr-3 file:border-0 file:bg-ifg-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-ifg-700">
                        @error('servico_imagem') <p class="form-error">{{ $message }}</p> @enderror
                        @if ($servico_imagem)
                            <img src="{{ $servico_imagem->temporaryUrl() }}" alt="Pré-visualização" class="mt-3 h-24 w-36 rounded-lg border border-gray-200 object-cover">
                        @endif
                    </div>

                    <div class="md:col-span-2">
                        <label for="servico_descricao" class="form-label">Descrição do serviço</label>
                        <textarea id="servico_descricao" wire:model="servico_descricao" rows="4" placeholder="Descreva os detalhes, prazos e escopo do serviço ofertado." class="form-input"></textarea>
                        @error('servico_descricao') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-actions md:col-span-2">
                        <button type="submit" wire:loading.attr="disabled" class="primary-button py-2">Salvar serviço</button>
                    </div>
                </form>
            </section>
        @endif

        <div class="data-table-card">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="card-title">Lista de serviços</h3>
                <span class="font-mono text-xs text-gray-400">{{ $this->servicos->count() }} cadastrados</span>
            </div>
            <table class="data-table">
                <thead>
                    <tr><th>Serviço / Tipo</th><th>Imagem</th><th>Descrição</th><th class="!text-right">Ações</th></tr>
                </thead>
                <tbody>
                    @forelse ($this->servicos as $servico)
                        <tr wire:key="servico-{{ $servico->id }}">
                            <td>
                                <div class="font-medium text-gray-900">{{ $servico->nome }}</div>
                                <div class="mt-0.5 text-xs text-gray-500">{{ $servico->tipo }}</div>
                            </td>
                            <td>
                                @if ($servico->imagem_path)
                                    <img src="{{ url('storage/'.ltrim($servico->imagem_path, '/')) }}" alt="" class="h-12 w-16 rounded-md object-cover">
                                @else
                                    <span class="text-xs text-gray-400">Sem imagem</span>
                                @endif
                            </td>
                            <td class="max-w-md text-xs">{{ $servico->descricao ? Str::limit($servico->descricao, 100) : 'Sem descrição' }}</td>
                            <td>
                                <div class="flex justify-end gap-3 text-xs font-semibold">
                                    <button type="button" wire:click="editServico({{ $servico->id }})" class="text-ifg-700 transition-colors hover:text-ifg-600">Editar</button>
                                    <button
                                        type="button"
                                        x-data
                                        @click="$dispatch('open-modal', {
                                            title: 'Remover Serviço',
                                            message: 'Tem certeza que deseja remover este serviço?',
                                            type: 'danger',
                                            confirmText: 'Remover',
                                            cancelText: 'Cancelar',
                                            onConfirm: () => $wire.deleteServico({{ $servico->id }})
                                        })"
                                        class="text-red-600 transition-colors hover:text-red-700"
                                    >Excluir</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state">Nenhum serviço cadastrado ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
