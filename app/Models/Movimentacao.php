<?php

namespace App\Models;

use App\Enums\TipoMovimentacao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('produto_id', 'tipo', 'quantidade', 'data', 'observação')]
class Movimentacao extends Model
{
    /** @use HasFactory<\Database\Factories\MovimentacaoFactory> */
    use HasFactory;

    protected $casts = [
        'tipo' => TipoMovimentacao::class,
        'quantidade' => 'intenger',
        'data' => 'date'
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

}
