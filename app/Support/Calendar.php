<?php

namespace App\Support;

class Calendar
{
    public const MONTHS = [
        1 => 'januar', 2 => 'februar', 3 => 'marec', 4 => 'april',
        5 => 'maj', 6 => 'junij', 7 => 'julij', 8 => 'avgust',
        9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'december',
    ];

    /**
     * Zapiše mesece v berljivo obliko, npr. [3,4,5] => "marec–maj",
     * [1,2,3,11,12] => "januar–marec, november–december".
     *
     * @param  array<int, int>|null  $months
     */
    public static function label(?array $months, string $empty = '—'): string
    {
        $months = array_values(array_unique(array_map('intval', $months ?? [])));
        sort($months);

        if ($months === []) {
            return $empty;
        }

        $ranges = [];
        $start = $previous = $months[0];

        foreach (array_slice($months, 1) as $month) {
            if ($month === $previous + 1) {
                $previous = $month;

                continue;
            }

            $ranges[] = [$start, $previous];
            $start = $previous = $month;
        }

        $ranges[] = [$start, $previous];

        $parts = array_map(function (array $range) {
            [$from, $to] = $range;

            if ($from === $to) {
                return self::MONTHS[$from];
            }

            return self::MONTHS[$from].'–'.self::MONTHS[$to];
        }, $ranges);

        return implode(', ', $parts);
    }

    /**
     * Kratke oznake mesecev za trakec koledarja.
     *
     * @param  array<int, int>|null  $months
     */
    public static function hasMonth(?array $months, int $month): bool
    {
        return in_array($month, array_map('intval', $months ?? []), true);
    }
}
