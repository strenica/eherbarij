<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['garden_plant_id', 'action', 'due_on', 'completed_on', 'notified'])]
class Reminder extends Model
{
    protected function casts(): array
    {
        return [
            'due_on' => 'date',
            'completed_on' => 'date',
            'notified' => 'boolean',
        ];
    }

    public function gardenPlant(): BelongsTo
    {
        return $this->belongsTo(GardenPlant::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('completed_on');
    }

    public function scopeDue(Builder $query): Builder
    {
        return $query->whereNull('completed_on')->whereDate('due_on', '<=', today());
    }
}
