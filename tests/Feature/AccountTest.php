<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Plant;
use App\Models\Reminder;
use App\Models\User;
use Database\Seeders\PlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PlantSeeder::class);
    }

    public function test_gost_ne_more_v_vrt(): void
    {
        $this->get('/vrt')->assertRedirect('/prijava');
    }

    public function test_registracija_ustvari_racun_in_prijavi(): void
    {
        $this->post('/registracija', [
            'name' => 'Maja Novak',
            'email' => 'maja@example.com',
            'password' => 'geslo12345',
            'password_confirmation' => 'geslo12345',
        ])->assertRedirect('/vrt');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'maja@example.com', 'role' => 'uporabnik']);
    }

    public function test_prijava_z_napacnim_geslom_ne_uspe(): void
    {
        $user = User::factory()->create(['email' => 'ana@example.com']);

        $this->post('/prijava', ['email' => 'ana@example.com', 'password' => 'napacno'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_prijava_ni_obcutljiva_na_velike_crke(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'geslo12345',
        ]);

        $this->post('/prijava', ['email' => 'Ana@Example.com', 'password' => 'geslo12345'])
            ->assertRedirect('/vrt');

        $this->assertAuthenticatedAs($user);
    }

    public function test_prijava_po_petih_poskusih_ustavi(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);
        $payload = ['email' => 'ana@example.com', 'password' => 'napacno'];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/prijava', $payload)->assertSessionHasErrors('email');
        }

        $this->post('/prijava', $payload)->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Preveč poskusov',
            session('errors')->first('email'),
        );
        $this->assertGuest();
    }

    public function test_omejitev_prijave_velja_tudi_ob_menjavi_glave(): void
    {
        User::factory()->create(['email' => 'ana@example.com', 'password' => 'geslo12345']);

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->withHeaders(['X-Forwarded-For' => '203.0.113.'.$attempt])
                ->post('/prijava', ['email' => 'ana@example.com', 'password' => 'napacno'])
                ->assertSessionHasErrors('email');
        }

        $this->withHeaders(['X-Forwarded-For' => '198.51.100.7'])
            ->post('/prijava', ['email' => 'ana@example.com', 'password' => 'geslo12345'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_neveljaven_plant_id_je_napaka_in_ne_500(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/vrt', ['plant_id' => 'abc', 'nickname' => 'Test', 'location' => 'notranjost'])
            ->assertSessionHasErrors('plant_id');

        $this->actingAs($user)
            ->post('/vrt', ['plant_id' => [1], 'nickname' => 'Test', 'location' => 'notranjost'])
            ->assertSessionHasErrors('plant_id');
    }

    public function test_neobjavljene_rastline_ni_mogoce_dodati(): void
    {
        $user = User::factory()->create();
        $plant = Plant::where('slug', 'tulipa')->firstOrFail();
        $plant->update(['published' => false]);

        $this->actingAs($user)
            ->post('/vrt', ['plant_id' => $plant->id, 'nickname' => 'Test', 'location' => 'notranjost'])
            ->assertSessionHasErrors('plant_id');
    }

    public function test_dodajanje_rastline_ustvari_opomnike(): void
    {
        $user = User::factory()->create();
        $plant = Plant::where('slug', 'monstera-deliciosa')->firstOrFail();

        $this->actingAs($user)
            ->post('/vrt', [
                'plant_id' => $plant->id,
                'nickname' => 'Monstera v dnevni',
                'location' => 'notranjost',
            ])
            ->assertRedirect();

        $gardenPlant = $user->gardenPlants()->firstOrFail();

        $this->assertSame(2, Reminder::where('garden_plant_id', $gardenPlant->id)->count());
        $this->assertDatabaseHas('reminders', ['garden_plant_id' => $gardenPlant->id, 'action' => 'zalivanje']);
    }

    public function test_vpis_v_dnevnik_premakne_opomnik(): void
    {
        $user = User::factory()->create();
        $plant = Plant::where('slug', 'aloe-vera')->firstOrFail();

        $this->actingAs($user)->post('/vrt', [
            'plant_id' => $plant->id,
            'nickname' => 'Aloja',
            'location' => 'notranjost',
        ]);

        $gardenPlant = $user->gardenPlants()->firstOrFail();

        $this->actingAs($user)->post("/vrt/{$gardenPlant->id}/dnevnik", [
            'action' => 'zalivanje',
            'happened_on' => today()->toDateString(),
            'note' => 'Zalita do konca.',
        ])->assertRedirect();

        $this->assertDatabaseHas('diary_entries', ['garden_plant_id' => $gardenPlant->id, 'action' => 'zalivanje']);
        $this->assertSame(1, Reminder::where('garden_plant_id', $gardenPlant->id)
            ->where('action', 'zalivanje')
            ->whereNull('completed_on')
            ->count());
    }

    public function test_opomnik_se_zakljuci_le_enkrat_in_ne_podre_strani(): void
    {
        $user = User::factory()->create();
        $plant = Plant::where('slug', 'ficus-elastica')->firstOrFail();

        $this->actingAs($user)->post('/vrt', [
            'plant_id' => $plant->id,
            'nickname' => 'Fikus',
            'location' => 'notranjost',
        ]);

        $gardenPlant = $user->gardenPlants()->firstOrFail();
        $reminder = Reminder::where('garden_plant_id', $gardenPlant->id)->whereNull('completed_on')->firstOrFail();

        $this->actingAs($user)->post("/vrt/{$gardenPlant->id}/opomnik/{$reminder->id}")->assertRedirect();
        $this->actingAs($user)->post("/vrt/{$gardenPlant->id}/opomnik/{$reminder->id}")->assertNotFound();

        $this->actingAs($user)->get('/vrt')->assertOk();
        $this->assertSame(1, $user->diaryEntries()->where('note', 'Opravljeno prek opomnika.')->count());
    }

    public function test_tuja_rastlina_ni_dostopna(): void
    {
        $lastnik = User::factory()->create();
        $vsiljivec = User::factory()->create();
        $gardenPlant = $lastnik->gardenPlants()->create(['nickname' => 'Fikus', 'location' => 'notranjost']);

        $this->actingAs($vsiljivec)->get("/vrt/{$gardenPlant->id}")->assertForbidden();
    }
}
