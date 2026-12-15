<?php

namespace App\Enums;

enum Water: string
{
    case Malo = 'malo';
    case Srednje = 'srednje';
    case Veliko = 'veliko';

    public function label(): string
    {
        return match ($this) {
            self::Malo => 'Malo',
            self::Srednje => 'Srednje',
            self::Veliko => 'Veliko',
        };
    }

    public function hint(): string
    {
        return match ($this) {
            self::Malo => 'Zalij, ko je zemlja popolnoma suha.',
            self::Srednje => 'Zalij, ko zgornja plast zemlje presuši.',
            self::Veliko => 'Zemlja naj ostane vlažna.',
        };
    }

    /**
     * Interval v dneh, iz katerega se izračunajo opomniki.
     */
    public function intervalDays(): int
    {
        return match ($this) {
            self::Malo => 14,
            self::Srednje => 7,
            self::Veliko => 3,
        };
    }
}
