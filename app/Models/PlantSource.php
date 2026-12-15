<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['plant_id', 'label', 'url'])]
class PlantSource extends Model
{
    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }
}
