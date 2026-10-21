<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimentacaoItem extends Model

{
    protected $table = 'movimentacoes_itens';


     protected $fillable = [
        'item_id',
        'item_nome',
        'patrimonio',
        'tipo',
        'descricao',
        'dados_anteriores',
        'dados_novos',
        'usuario_nome',
    ];

    protected function casts(): array
    {
        return [
            'dados_anteriores' => 'array',
            'dados_novos' => 'array',
        ];
    }
}
