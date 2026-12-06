<?php

namespace App\Enums;

enum TipoMovimentacao : string
{
    case Entrada = 'entrada';
    case Saida = 'saida';

    public function label(): string
    {
        return match ($this) {
            self::Entrada => 'Entrada',
            self::Saida => 'Saida'
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Entrada => 'blue',
            self::Saida => 'red'
        };
    }
}
