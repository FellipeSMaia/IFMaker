<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    protected $fillable = ['titulo', 'descricao', 'categoria', 'status', 'imagem'];
}