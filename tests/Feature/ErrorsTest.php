<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorsTest extends TestCase
{
    use RefreshDatabase;

    public function test_neobstojeca_stran_je_v_slovenscini(): void
    {
        $this->get('/te-strani-ni')
            ->assertNotFound()
            ->assertSee('Te strani ni.');
    }

    public function test_zaprta_stran_je_v_slovenscini(): void
    {
        $user = User::factory()->create(['role' => Role::Uporabnik]);

        $this->actingAs($user)
            ->get('/moderacija')
            ->assertForbidden()
            ->assertSee('Za to stran nimate pravice.');
    }
}
