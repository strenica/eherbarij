<?php

namespace App\Enums;

enum Role: string
{
    case Uporabnik = 'uporabnik';
    case Moderator = 'moderator';
    case Skrbnik = 'skrbnik';

    public function label(): string
    {
        return match ($this) {
            self::Uporabnik => 'Uporabnik',
            self::Moderator => 'Moderator',
            self::Skrbnik => 'Skrbnik',
        };
    }

    public function canModerate(): bool
    {
        return $this !== self::Uporabnik;
    }
}
