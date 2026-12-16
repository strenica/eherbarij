<?php

namespace Tests\Feature;

use App\Models\Plant;
use Database\Seeders\PlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandbookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PlantSeeder::class);
    }

    public function test_prirocnik_prikaze_vse_rastline(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Monstera')
            ->assertSee('Tulipan')
            ->assertSee('20 rastlin');
    }

    public function test_iskanje_po_slovenskem_imenu(): void
    {
        $this->get('/?q=bazilika')
            ->assertOk()
            ->assertSee('Bazilika')
            ->assertDontSee('Monstera deliciosa');
    }

    public function test_iskanje_deluje_brez_sumnikov(): void
    {
        $this->get('/?q=rozmarin')
            ->assertOk()
            ->assertSee('Rožmarin');

        $this->get('/?q=Rožmarin')
            ->assertOk()
            ->assertSee('Rožmarin');
    }

    public function test_iskanje_po_latinskem_imenu(): void
    {
        $this->get('/?q=Solanum')
            ->assertOk()
            ->assertSee('Paradižnik');
    }

    public function test_iskanje_zadene_ime_in_ne_druzine(): void
    {
        $this->get('/?q=rosa')
            ->assertOk()
            ->assertSee('Vrtnica')
            ->assertDontSee('Jagoda');
    }

    public function test_iskanje_nicle_ni_prazno_iskanje(): void
    {
        $this->get('/?q=0')
            ->assertOk()
            ->assertSee('Ni rastline, ki bi ustrezala');
    }

    public function test_api_ne_postavlja_piskotkov(): void
    {
        $this->getJson('/api/rastline')
            ->assertOk()
            ->assertHeaderMissing('Set-Cookie');
    }

    public function test_odstotek_je_navadna_crka_in_ne_nadomestni_znak(): void
    {
        $this->get('/?q=%25')
            ->assertOk()
            ->assertSee('Ni rastline, ki bi ustrezala');
    }

    public function test_podcrtaj_je_navadna_crka(): void
    {
        $this->get('/?q=_')
            ->assertOk()
            ->assertSee('Ni rastline, ki bi ustrezala');
    }

    public function test_smeski_ne_vrnejo_vsega(): void
    {
        $this->get('/?q=🌿')
            ->assertOk()
            ->assertSee('Ni rastline, ki bi ustrezala');
    }

    public function test_filter_po_svetlobi_in_notranjosti(): void
    {
        $this->get('/?light=sonce&indoor=1')
            ->assertOk()
            ->assertSee('Aloja')
            ->assertSee('Bazilika')
            ->assertDontSee('Monstera deliciosa');
    }

    public function test_filter_brez_zadetkov_prikaze_namig(): void
    {
        $this->get('/?q=xyzzy')
            ->assertOk()
            ->assertSee('Ni rastline, ki bi ustrezala');
    }

    public function test_stran_rastline_prikaze_podatke_in_vire(): void
    {
        $this->get('/rastlina/monstera-deliciosa')
            ->assertOk()
            ->assertSee('Kako jo negovati')
            ->assertSee('Pogoste bolezni')
            ->assertSee('Kew: Plants of the World Online')
            ->assertSee('Strupena za hišne ljubljenčke');
    }

    public function test_neobjavljena_rastlina_ni_v_stevilu_prirocnika(): void
    {
        Plant::where('slug', 'tulipa')->update(['published' => false]);

        $this->get('/?q=xyzzy')
            ->assertOk()
            ->assertSee('V priročniku je 19 rastlin.');
    }

    public function test_neobjavljena_rastlina_ni_dostopna(): void
    {
        $plant = Plant::where('slug', 'tulipa')->firstOrFail();
        $plant->update(['published' => false]);

        $this->get('/rastlina/tulipa')->assertNotFound();
    }

    public function test_seznam_parametrov_ne_podre_strani(): void
    {
        $this->get('/?q[]=monstera&light[]=sonce')->assertOk();
        $this->getJson('/api/rastline?q[]=monstera')->assertOk();
    }

    public function test_api_vrne_seznam_v_json(): void
    {
        $this->getJson('/api/rastline?light=sonce')
            ->assertOk()
            ->assertJsonStructure(['count', 'data' => [['slug', 'name_sl', 'name_lat', 'light', 'url']]])
            ->assertJsonPath('data.0.light', 'sonce');
    }
}
