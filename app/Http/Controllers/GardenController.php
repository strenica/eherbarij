<?php

namespace App\Http\Controllers;

use App\Models\GardenPlant;
use App\Models\Plant;
use App\Support\CareSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GardenController extends Controller
{
    public function index(Request $request): View
    {
        $gardenPlants = $request->user()
            ->gardenPlants()
            ->with(['plant', 'reminders'])
            ->orderBy('nickname')
            ->get();

        $gardenPlants->each(fn (GardenPlant $gardenPlant) => CareSchedule::ensureFor($gardenPlant));

        return view('garden.index', [
            'gardenPlants' => $gardenPlants,
            'handbook' => Plant::query()->published()->orderBy('name_sl')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plant_id' => [
                'nullable',
                'integer',
                Rule::exists('plants', 'id')->where('published', true),
            ],
            'nickname' => ['required', 'string', 'max:120'],
            'location' => ['required', 'in:notranjost,balkon,vrt'],
            'acquired_on' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $gardenPlant = $request->user()->gardenPlants()->create($data);
        CareSchedule::ensureFor($gardenPlant);

        return redirect()
            ->route('garden.show', $gardenPlant)
            ->with('status', 'Rastlina je v vrtu. Opomniki so nastavljeni.');
    }

    public function show(Request $request, GardenPlant $gardenPlant): View
    {
        abort_unless($gardenPlant->user_id === $request->user()->id, 403);

        $gardenPlant->load(['plant', 'diaryEntries', 'reminders']);
        CareSchedule::ensureFor($gardenPlant);

        return view('garden.show', [
            'gardenPlant' => $gardenPlant->refresh()->load(['plant', 'diaryEntries', 'reminders']),
            'actions' => CareSchedule::ACTIONS,
        ]);
    }

    public function storeEntry(Request $request, GardenPlant $gardenPlant): RedirectResponse
    {
        abort_unless($gardenPlant->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'action' => ['required', 'in:'.implode(',', CareSchedule::ACTIONS)],
            'happened_on' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $gardenPlant->diaryEntries()->create($data + ['user_id' => $request->user()->id]);

        $gardenPlant->reminders()
            ->where('action', $data['action'])
            ->whereNull('completed_on')
            ->delete();

        CareSchedule::ensureFor($gardenPlant);

        return redirect()
            ->route('garden.show', $gardenPlant)
            ->with('status', 'Vpisano v dnevnik.');
    }

    public function completeReminder(Request $request, GardenPlant $gardenPlant, int $reminder): RedirectResponse
    {
        abort_unless($gardenPlant->user_id === $request->user()->id, 403);

        $entry = $gardenPlant->reminders()->whereKey($reminder)->whereNull('completed_on')->firstOrFail();
        $entry->update(['completed_on' => today()]);

        $gardenPlant->diaryEntries()->create([
            'user_id' => $request->user()->id,
            'action' => $entry->action,
            'happened_on' => today(),
            'note' => 'Opravljeno prek opomnika.',
        ]);

        CareSchedule::ensureFor($gardenPlant);

        return redirect()
            ->route('garden.show', $gardenPlant)
            ->with('status', 'Opomnik je zaključen.');
    }

    public function destroy(Request $request, GardenPlant $gardenPlant): RedirectResponse
    {
        abort_unless($gardenPlant->user_id === $request->user()->id, 403);

        $gardenPlant->delete();

        return redirect()->route('garden.index')->with('status', 'Rastlina je odstranjena iz vrta.');
    }
}
