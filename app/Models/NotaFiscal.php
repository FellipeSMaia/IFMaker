<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\NotaFiscalHistorico;

class NotaFiscal extends Model
{
    use SoftDeletes;

    protected $table = 'notas_fiscais';
    protected $fillable = ['numero', 'chave_acesso', 'fornecedor', 'valor', 'caminho_arquivo', 'data_emissao', 'data_expiracao', 'status', 'observacoes'];

    protected function casts(): array
    {
        return ['valor' => 'decimal:2', 'data_emissao' => 'date', 'data_expiracao' => 'date'];
    }

    public function itens(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'inventario_nota_fiscal', 'nota_fiscal_id', 'item_id');
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(NotaFiscalHistorico::class);
    }

    public function proximaDoVencimento(): bool
    {
        $dias = now()->startOfDay()->diffInDays($this->data_expiracao, false);
        return $dias >= 0 && $dias <= 30;
    }
}