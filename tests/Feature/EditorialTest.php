<?php

namespace Tests\Feature;

use App\Enums\ContributionStatus;
use App\Enums\Role;
use App\Models\Contribution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialTest extends TestCase
{
    use RefreshDatabase;

    public function test_uporabnik_odda_prispevek_in_konca_v_pregledu(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/prispevki', [
            'title' => 'Kako sem rešil rdečo pršico',
            'body' => 'Na fikusu se je pojavila rdeča pršica; pomagalo je pršenje z vodo in milom.',
        ])->assertRedirect();

        $contribution = Contribution::firstOrFail();
        $this->assertSame(ContributionStatus::Osnutek, $contribution->status);

        $this->actingAs($user)->post("/prispevki/{$contribution->id}/oddaj")->assertRedirect();

        $this->assertSame(ContributionStatus::Vpregledu, $contribution->refresh()->status);
    }

    public function test_uporabnik_ne_more_v_moderacijo(): void
    {
        $user = User::factory()->create(['role' => Role::Uporabnik]);

        $this->actingAs($user)->get('/moderacija')->assertForbidden();
    }

    public function test_moderator_objavi_prispevek(): void
    {
        $moderator = User::factory()->create(['role' => Role::Moderator]);
        $contribution = Contribution::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Prispevek za pregled',
            'body' => 'Besedilo prispevka, ki čaka na odločitev moderatorja.',
            'status' => ContributionStatus::Vpregledu,
        ]);

        $this->actingAs($moderator)
            ->post("/moderacija/{$contribution->id}/odobri")
            ->assertRedirect();

        $this->assertSame(ContributionStatus::Objavljeno, $contribution->refresh()->status);
        $this->assertSame($moderator->id, $contribution->reviewed_by);
    }

    public function test_zavrnitev_zahteva_obrazlozitev(): void
    {
        $moderator = User::factory()->create(['role' => Role::Moderator]);
        $contribution = Contribution::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Prispevek za zavrnitev',
            'body' => 'Besedilo prispevka, ki bo zavrnjen brez obrazložitve.',
            'status' => ContributionStatus::Vpregledu,
        ]);

        $this->actingAs($moderator)
            ->post("/moderacija/{$contribution->id}/zavrni", ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->assertSame(ContributionStatus::Vpregledu, $contribution->refresh()->status);
    }

    public function test_skrbnik_spremeni_vlogo_uporabniku(): void
    {
        $skrbnik = User::factory()->create(['role' => Role::Skrbnik]);
        $user = User::factory()->create(['role' => Role::Uporabnik]);

        $this->actingAs($skrbnik)
            ->patch("/skrbnik/uporabniki/{$user->id}", ['role' => Role::Moderator->value])
            ->assertRedirect();

        $this->assertSame(Role::Moderator, $user->refresh()->role);
    }

    public function test_skrbnik_ne_more_spremeniti_svoje_vloge(): void
    {
        $skrbnik = User::factory()->create(['role' => Role::Skrbnik]);

        $this->actingAs($skrbnik)
            ->patch("/skrbnik/uporabniki/{$skrbnik->id}", ['role' => Role::Uporabnik->value])
            ->assertForbidden();
    }
}
