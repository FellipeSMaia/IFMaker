<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emprestimo extends Model
{
    use SoftDeletes;

    protected $table = 'emprestimos';

    protected $fillable = [
        'aluno_nome',
        'aluno_matricula',
        'item_id',
        'item_substituto_id',
        'quantidade',
        'quantidade_devolvida',
        'quantidade_perdida',
        'tipo_devolucao',
        'data_emissao',
        'data_devolucao',
        'motivo',
        'observacoes_devolucao',
        'status',
        'solicitante_id',
        'solicitante_type',
        'data_devolucao_real',
    ];

    protected function casts(): array
    {
        return [
            'quantidade' => 'integer',
            'quantidade_devolvida' => 'integer',
            'quantidade_perdida' => 'integer',
            'data_emissao' => 'datetime',
            'data_devolucao' => 'datetime',
            'data_devolucao_real' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function itemSubstituto(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_substituto_id');
    }

    public function solicitante(): MorphTo
    {
        return $this->morphTo();
    }
}
