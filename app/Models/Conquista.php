<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conquista extends Model
{
    use SoftDeletes;

    protected $fillable = ['titulo', 'descricao', 'imagem', 'link'];
}
