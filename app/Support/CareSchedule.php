<?php

namespace App\Support;

use App\Models\GardenPlant;
use App\Models\Reminder;
use Illuminate\Support\Carbon;

/**
 * Iz pravil nege izračuna, kdaj je rastlino treba zaliti, pognojiti ali presaditi.
 */
class CareSchedule
{
    public const ACTIONS = ['zalivanje', 'gnojenje', 'presajanje', 'opažanje'];

    public static function intervalFor(string $action, ?\App\Models\Plant $plant): int
    {
        return match ($action) {
            'zalivanje' => $plant?->water->intervalDays() ?? 7,
            'gnojenje' => 30,
            'presajanje' => 180,
            default => 14,
        };
    }

    public static function nextDue(string $action, ?\App\Models\Plant $plant, ?Carbon $lastDone): Carbon
    {
        $base = $lastDone ? $lastDone->copy() : today();

        return $base->addDays(self::intervalFor($action, $plant));
    }

    /**
     * Poskrbi, da ima rastlina odprt opomnik za zalivanje in gnojenje.
     */
    public static function ensureFor(GardenPlant $gardenPlant): void
    {
        $gardenPlant->loadMissing('plant');

        foreach (['zalivanje', 'gnojenje'] as $action) {
            $open = $gardenPlant->reminders()
                ->where('action', $action)
                ->whereNull('completed_on')
                ->exists();

            if ($open) {
                continue;
            }

            $last = $gardenPlant->diaryEntries()
                ->where('action', $action)
                ->max('happened_on');

            $due = self::nextDue($action, $gardenPlant->plant, $last ? Carbon::parse($last) : null);

            $exists = Reminder::query()
                ->where('garden_plant_id', $gardenPlant->id)
                ->where('action', $action)
                ->whereDate('due_on', $due->toDateString())
                ->whereNull('completed_on')
                ->exists();

            if ($exists) {
                continue;
            }

            Reminder::create([
                'garden_plant_id' => $gardenPlant->id,
                'action' => $action,
                'due_on' => $due->toDateString(),
            ]);
        }
    }

    public static function label(string $action): string
    {
        return match ($action) {
            'zalivanje' => 'Zalivanje',
            'gnojenje' => 'Gnojenje',
            'presajanje' => 'Presajanje',
            'opažanje' => 'Opažanje',
            default => ucfirst($action),
        };
    }
}
