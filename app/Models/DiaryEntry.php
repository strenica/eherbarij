<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['garden_plant_id', 'user_id', 'action', 'happened_on', 'note', 'photo_path'])]
class DiaryEntry extends Model
{
    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
        ];
    }

    public function gardenPlant(): BelongsTo
    {
        return $this->belongsTo(GardenPlant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
