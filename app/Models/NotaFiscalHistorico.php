<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaFiscalHistorico extends Model
{
    protected $fillable = ['nota_fiscal_id', 'user_id', 'acao', 'dados'];
    protected function casts(): array { return ['dados' => 'array']; }
    public function notaFiscal(): BelongsTo { return $this->belongsTo(NotaFiscal::class); }
}