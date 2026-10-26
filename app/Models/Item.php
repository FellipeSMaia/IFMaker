<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\LaboratorioItem;

class Item extends Model
{
    use SoftDeletes;

    protected $table = 'itens';

    protected $fillable = [
        'nome',
        'patrimonio',
        'categoria',
        'quantidade',
        'ativo',
        'disponibilidade',
        'descricao',
    ];

    protected function casts(): array
    {
        return [
            'quantidade' => 'integer',
        ];
    }

    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }

    public function laboratorioItem(): HasOne
    {
        return $this->hasOne(LaboratorioItem::class, 'inventario_id');
    }

    public function notasFiscais(): BelongsToMany
    {
        return $this->belongsToMany(NotaFiscal::class, 'inventario_nota_fiscal', 'item_id', 'nota_fiscal_id');
    }
}