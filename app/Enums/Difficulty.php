<?php

namespace App\Enums;

enum Difficulty: string
{
    case Lahka = 'lahka';
    case Srednja = 'srednja';
    case Zahtevna = 'zahtevna';

    public function label(): string
    {
        return match ($this) {
            self::Lahka => 'Lahka',
            self::Srednja => 'Srednja',
            self::Zahtevna => 'Zahtevna',
        };
    }
}
