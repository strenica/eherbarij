<?php

namespace Tests\Unit;

use App\Support\Calendar;
use PHPUnit\Framework\TestCase;

class CalendarTest extends TestCase
{
    public function test_zaporedni_meseci_se_stisnejo_v_obseg(): void
    {
        $this->assertSame('marec–maj', Calendar::label([3, 4, 5]));
    }

    public function test_netrajni_meseci_se_nastejejo(): void
    {
        $this->assertSame('januar–marec, november–december', Calendar::label([12, 1, 2, 3, 11]));
    }

    public function test_prazen_seznam_vrne_pomiscljaj(): void
    {
        $this->assertSame('—', Calendar::label([]));
        $this->assertSame('—', Calendar::label(null));
    }

    public function test_preverjanje_posameznega_meseca(): void
    {
        $this->assertTrue(Calendar::hasMonth([4, 5], 5));
        $this->assertFalse(Calendar::hasMonth([4, 5], 6));
        $this->assertFalse(Calendar::hasMonth(null, 6));
    }
}
