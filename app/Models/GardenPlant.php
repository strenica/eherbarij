<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'plant_id', 'nickname', 'location', 'acquired_on', 'notes'])]
class GardenPlant extends Model
{
    protected function casts(): array
    {
        return [
            'acquired_on' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function diaryEntries(): HasMany
    {
        return $this->hasMany(DiaryEntry::class)->latest('happened_on');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class)->orderBy('due_on');
    }

    public function lastEntry(string $action): ?DiaryEntry
    {
        return $this->diaryEntries()->where('action', $action)->first();
    }
}
