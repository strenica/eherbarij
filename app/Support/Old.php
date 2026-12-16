<?php

namespace App\Support;

class Old
{
    /**
     * Vrednost polja iz prejšnjega poskusa, če je besedilo. Seznam (title[]=x)
     * bi sicer podrl izpis strani.
     */
    public static function text(string $key, string $default = ''): string
    {
        $value = old($key);

        return is_string($value) ? $value : $default;
    }
}
