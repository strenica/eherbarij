<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    /**
     * Kategorije, v katere se razvrsti priročnik.
     */
    private const CATEGORIES = [
        'sobna' => ['slug' => 'sobne-rastline', 'name' => 'Sobne rastline'],
        'zelišče' => ['slug' => 'zelisca', 'name' => 'Zelišča'],
        'vrtnina' => ['slug' => 'vrtnine', 'name' => 'Vrtnine'],
        'grm' => ['slug' => 'grmi', 'name' => 'Grmi in grmovnice'],
        'čebulnica' => ['slug' => 'cebulnice', 'name' => 'Čebulnice'],
    ];

    /**
     * Naslovi virov, navedenih v podatkih o rastlinah.
     */
    private const SOURCE_URLS = [
        'Kew: Plants of the World Online' => 'https://powo.science.kew.org/',
        'ASPCA: Toxic and Non-Toxic Plants' => 'https://www.aspca.org/pet-care/animal-poison-control/toxic-and-non-toxic-plants',
        'American Orchid Society: Phalaenopsis culture' => 'https://www.aos.org/orchids/orchid-care.aspx',
        'Semenarna Ljubljana: navodila za setev' => 'https://www.semenarna.si/',
    ];

    public function run(): void
    {
        $categories = [];

        foreach (self::CATEGORIES as $type => $definition) {
            $categories[$type] = Category::updateOrCreate(
                ['slug' => $definition['slug']],
                ['name' => $definition['name'], 'sort_order' => array_search($type, array_keys(self::CATEGORIES), true)],
            );
        }

        $plants = $this->read('plants.json');
        $photos = $this->read('photos.json');

        foreach ($plants as $plant) {
            $photo = $photos[$plant['name_lat']] ?? [];

            $model = Plant::updateOrCreate(
                ['slug' => $plant['slug']],
                [
                    'category_id' => $categories[$plant['type']]->id,
                    'name_sl' => $plant['name_sl'],
                    'name_lat' => $plant['name_lat'],
                    'family' => $plant['family'],
                    'type' => $plant['type'],
                    'indoor' => $plant['indoor'],
                    'light' => $plant['light'],
                    'water' => $plant['water'],
                    'difficulty' => $plant['difficulty'],
                    'soil' => $plant['soil'],
                    'temp_min' => $plant['temp_min'],
                    'temp_max' => $plant['temp_max'],
                    'humidity' => $plant['humidity'],
                    'size' => $plant['size'],
                    'sowing' => $plant['sowing'],
                    'flowering' => $plant['flowering'],
                    'harvest' => $plant['harvest'],
                    'care' => $plant['care'],
                    'diseases' => $plant['diseases'],
                    'problems' => $plant['problems'],
                    'pets' => $plant['pets'],
                    'pets_toxic' => ! str_starts_with($plant['pets'], 'ni strupena'),
                    'cover_image' => $photo['file'] ?? null,
                    'image_license' => $photo['license'] ?? null,
                    'image_author' => $photo['artist'] ?? null,
                    'image_source_url' => $photo['page'] ?? null,
                    'published' => true,
                    'published_at' => now(),
                ],
            );

            $model->sources()->delete();

            foreach ($plant['sources'] as $index => $label) {
                $model->sources()->create([
                    'label' => $label,
                    'url' => self::SOURCE_URLS[$label] ?? null,
                ]);
            }
        }

        $this->command?->info(count($plants).' rastlin v priročniku.');
    }

    /**
     * @return array<int|string, mixed>
     */
    private function read(string $file): array
    {
        $path = database_path('data/'.$file);

        if (! file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    }
}
