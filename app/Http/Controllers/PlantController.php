<?php

namespace App\Http\Controllers;

use App\Enums\Difficulty;
use App\Enums\Light;
use App\Enums\Water;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->input('q', '')),
            'light' => Light::tryFrom((string) $request->input('light'))?->value,
            'water' => Water::tryFrom((string) $request->input('water'))?->value,
            'difficulty' => Difficulty::tryFrom((string) $request->input('difficulty'))?->value,
            'type' => $this->type($request),
            'indoor' => $request->boolean('indoor'),
        ];

        $plants = Plant::query()
            ->published()
            ->filter($filters)
            ->orderBy('name_sl')
            ->get();

        if ($request->header('HX-Request')) {
            return view('plants._results', compact('plants', 'filters'));
        }

        return view('plants.index', [
            'plants' => $plants,
            'filters' => $filters,
            'types' => ['sobna', 'zelišče', 'vrtnina', 'grm', 'čebulnica'],
        ]);
    }

    public function show(Plant $plant): View
    {
        abort_unless($plant->published, 404);

        $plant->load(['category', 'sources']);

        return view('plants.show', ['plant' => $plant]);
    }

    /**
     * Javni del REST API-ja: seznam rastlin z omejitvami.
     */
    public function api(Request $request)
    {
        $filters = [
            'q' => trim((string) $request->input('q', '')),
            'light' => Light::tryFrom((string) $request->input('light'))?->value,
            'water' => Water::tryFrom((string) $request->input('water'))?->value,
            'difficulty' => Difficulty::tryFrom((string) $request->input('difficulty'))?->value,
            'type' => $this->type($request),
            'indoor' => $request->boolean('indoor'),
        ];

        $plants = Plant::query()
            ->published()
            ->filter($filters)
            ->orderBy('name_sl')
            ->get()
            ->map(fn (Plant $plant) => [
                'slug' => $plant->slug,
                'name_sl' => $plant->name_sl,
                'name_lat' => $plant->name_lat,
                'family' => $plant->family,
                'type' => $plant->type,
                'indoor' => $plant->indoor,
                'light' => $plant->light->value,
                'water' => $plant->water->value,
                'difficulty' => $plant->difficulty->value,
                'url' => route('plants.show', $plant),
            ]);

        return response()->json(['count' => $plants->count(), 'data' => $plants]);
    }

    private function type(Request $request): ?string
    {
        $type = (string) $request->input('type');

        return in_array($type, ['sobna', 'zelišče', 'vrtnina', 'grm', 'čebulnica'], true) ? $type : null;
    }
}
