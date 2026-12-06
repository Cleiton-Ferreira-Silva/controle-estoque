<?php

namespace App\Models;

use App\Enums\TipoMovimentacao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('produto', 'tipo', 'quantidade', 'data', 'observação')]
class Movimentacao extends Model
{
    /** @use HasFactory<\Database\Factories\MovimentacaoFactory> */
    use HasFactory;

    protected $castas = [
        'produto' => Produto::class,
        'tipo' => TipoMovimentacao::class
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

}
