<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratorioItem extends Model
{
    protected $table = 'laboratorio_itens';

    protected $fillable = [
        'inventario_id',
        'imagem_path',
        'especificacoes_tecnicas',
    ];

    public function inventario(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'inventario_id');
    }
}
