<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriaFoto extends Model
{
    protected $table = 'galeria_fotos';
    protected $fillable = ['evento_id', 'caminho_foto', 'legenda', 'data'];
    protected function casts(): array { return ['data' => 'date']; }
    public function evento(): BelongsTo { return $this->belongsTo(Evento::class); }
}