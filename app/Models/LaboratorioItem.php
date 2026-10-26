<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboratorioItem extends Model
{
    use SoftDeletes;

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
