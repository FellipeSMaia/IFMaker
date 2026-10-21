<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacaoSistema extends Model
{
    protected $table = 'notificacoes_sistema';
    protected $fillable = ['user_id', 'tipo', 'titulo', 'mensagem', 'lida_em'];
    protected function casts(): array { return ['lida_em' => 'datetime']; }
}