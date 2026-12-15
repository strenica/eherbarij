<?php

namespace App\Support;

use Illuminate\Support\Str;

class SearchText
{
    /**
     * Pripravi besedilo za iskanje: male črke in brez šumnikov,
     * da "sivka" najde tudi "Sivka" in "zelišče" tudi "zelisce".
     */
    public static function normalize(?string $value): string
    {
        return Str::lower(Str::ascii((string) $value));
    }
}
