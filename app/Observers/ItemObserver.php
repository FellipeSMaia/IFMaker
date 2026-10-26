<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\NotificacaoSistema;
use App\Models\User;
use App\Models\MovimentacaoItem;
use Illuminate\Support\Facades\Auth;

class ItemObserver
{
    public function deleting(Item $item): void
    {
        $item->laboratorioItem()?->delete();
        $item->loadMissing('notasFiscais');

        foreach ($item->notasFiscais as $nota) {
            $mensagem = "O item {$item->nome} foi removido do inventário e desvinculado da Nota Fiscal {$nota->numero}.";
            User::query()->get()->each(fn (User $admin) => NotificacaoSistema::create([
                'user_id' => $admin->id,
                'tipo' => 'warning',
                'titulo' => 'Item desvinculado de nota fiscal',
                'mensagem' => $mensagem,
            ]));
        }
        
    }
     public function created(Item $item): void
    {
        $this->registrar(
        $item,
        'cadastro_item',
        'Item cadastrado no inventário.',
        null,
        $item->getAttributes()
);
    }

    public function updated(Item $item): void
    {
        $alteracoes = $item->getChanges();

        unset(
            $alteracoes['updated_at']
        );

        if (empty($alteracoes)) {
            return;
        }

        $quantidadeAlterada = array_key_exists(
            'quantidade',
            $alteracoes
        );

        $tipo = $quantidadeAlterada
            ? 'alteracao_quantidade'
            : 'edicao';

        $tipo = 'edicao_item';

        $descricao = $quantidadeAlterada
            ? 'Quantidade do item alterada.'
            : 'Informações do item editadas.';

        $anteriores = [];

        foreach (array_keys($alteracoes) as $campo) {
            $anteriores[$campo] = $item->getOriginal($campo);
        }

        $this->registrar(
            $item,
            $tipo,
            $descricao,
            $anteriores,
            $alteracoes
        );
    }

    public function deleted(Item $item): void
    {
        $this->registrar(
            $item,
            'exclusao_item',
            'Item excluído do inventário.',
            $item->getAttributes(),
            null
        );
    }

    private function registrar(
        Item $item,
        string $tipo,
        string $descricao,
        ?array $anteriores,
        ?array $novos
    ): void {
        $usuario = Auth::guard('web')->user()
            ?? Auth::guard('monitor')->user();

        MovimentacaoItem::create([
            'item_id' => $item->exists ? $item->getKey() : null,
            'item_nome' => $item->nome,
            'patrimonio' => $item->patrimonio,
            'tipo' => $tipo,
            'descricao' => $descricao,
            'dados_anteriores' => $anteriores,
            'dados_novos' => $novos,
            'usuario_nome' => $usuario?->nome
                ?? $usuario?->name
                ?? 'Sistema',
        ]);
    }
}