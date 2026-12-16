<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\Light;
use App\Enums\Water;
use App\Support\SearchText;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id', 'author_id', 'slug', 'name_sl', 'name_lat', 'family', 'type',
    'indoor', 'light', 'water', 'difficulty', 'soil', 'temp_min', 'temp_max',
    'humidity', 'size', 'sowing', 'flowering', 'harvest', 'care', 'diseases',
    'problems', 'pets', 'pets_toxic', 'cover_image', 'image_license',
    'image_author', 'image_source_url', 'published', 'published_at',
])]
class Plant extends Model
{
    protected static function booted(): void
    {
        static::saving(function (Plant $plant) {
            $plant->search_text = SearchText::normalize(implode(' ', array_filter([
                $plant->name_sl,
                $plant->name_lat,
            ])));
        });
    }

    protected function casts(): array
    {
        return [
            'indoor' => 'boolean',
            'pets_toxic' => 'boolean',
            'published' => 'boolean',
            'published_at' => 'datetime',
            'sowing' => 'array',
            'flowering' => 'array',
            'harvest' => 'array',
            'light' => Light::class,
            'water' => Water::class,
            'difficulty' => Difficulty::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(PlantSource::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function favouritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favourites')->withTimestamps();
    }

    /**
     * WebP različici fotografije za srcset, če sta na disku.
     */
    public function coverSrcset(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        $small = preg_replace('/\.jpg$/', '-360.webp', $this->cover_image);
        $large = preg_replace('/\.jpg$/', '-800.webp', $this->cover_image);

        if (! file_exists(public_path($small)) || ! file_exists(public_path($large))) {
            return null;
        }

        return asset($small).' 360w, '.asset($large).' 800w';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    /**
     * Filtri priročnika: iskanje po imenu ter omejitve po svetlobi,
     * zalivanju, težavnosti, tipu in primernosti za notranjost.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $term) {
                $term = SearchText::normalize($term);

                if ($term === '') {
                    // Iskani niz so sama ločila ali smeški, zato ne ustreza nobena rastlina.
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->whereRaw("search_text LIKE ? ESCAPE '\\'", [SearchText::pattern($term)]);
            })
            ->when($filters['light'] ?? null, fn (Builder $query, string $value) => $query->where('light', $value))
            ->when($filters['water'] ?? null, fn (Builder $query, string $value) => $query->where('water', $value))
            ->when($filters['difficulty'] ?? null, fn (Builder $query, string $value) => $query->where('difficulty', $value))
            ->when($filters['type'] ?? null, fn (Builder $query, string $value) => $query->where('type', $value))
            ->when(! empty($filters['indoor']), fn (Builder $query) => $query->where('indoor', true));
    }
}
