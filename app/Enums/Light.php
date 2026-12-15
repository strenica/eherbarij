<?php

namespace App\Enums;

enum Light: string
{
    case Senca = 'senca';
    case Polsenca = 'polsenca';
    case Sonce = 'sonce';

    public function label(): string
    {
        return match ($this) {
            self::Senca => 'Senca',
            self::Polsenca => 'Polsenca',
            self::Sonce => 'Sonce',
        };
    }

    public function hint(): string
    {
        return match ($this) {
            self::Senca => 'Uspeva brez neposredne svetlobe.',
            self::Polsenca => 'Svetlo mesto brez opoldanskega sonca.',
            self::Sonce => 'Potrebuje vsaj 6 ur neposrednega sonca.',
        };
    }
}
