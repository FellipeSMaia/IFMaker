<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    protected $fillable = ['titulo', 'conteudo', 'imagem', 'data_publicacao'];
    protected function casts(): array { return ['data_publicacao' => 'date']; }
}