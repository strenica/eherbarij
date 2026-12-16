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
        return trim(Str::lower(Str::ascii((string) $value)));
    }

    /**
     * Vzorec za LIKE, kjer % in _ ostaneta navadna znaka.
     */
    public static function pattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
