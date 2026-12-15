<?php

namespace App\Enums;

enum ContributionStatus: string
{
    case Osnutek = 'osnutek';
    case Vpregledu = 'v_pregledu';
    case Objavljeno = 'objavljeno';
    case Zavrnjeno = 'zavrnjeno';

    public function label(): string
    {
        return match ($this) {
            self::Osnutek => 'Osnutek',
            self::Vpregledu => 'V pregledu',
            self::Objavljeno => 'Objavljeno',
            self::Zavrnjeno => 'Zavrnjeno',
        };
    }
}
