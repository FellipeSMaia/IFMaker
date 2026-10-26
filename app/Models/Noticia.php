<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use SoftDeletes;

    protected $fillable = ['titulo', 'conteudo', 'imagem', 'data_publicacao'];
    protected function casts(): array { return ['data_publicacao' => 'date']; }
}