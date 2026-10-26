<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evento extends Model
{
    use SoftDeletes;

    protected $fillable = ['titulo', 'subtitulo', 'tipo', 'descricao', 'data_inicio', 'data_fim', 'local', 'responsavel', 'status', 'link_externo', 'imagem_capa', 'participacoes', 'alunos_envolvidos'];
    protected function casts(): array { return ['data_inicio' => 'datetime', 'data_fim' => 'datetime', 'participacoes' => 'integer', 'alunos_envolvidos' => 'integer']; }
    public function fotos(): HasMany { return $this->hasMany(GaleriaFoto::class); }
}