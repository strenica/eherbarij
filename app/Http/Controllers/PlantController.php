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
        $filters = $this->filters($request);

        $plants = Plant::query()
            ->published()
            ->filter($filters)
            ->orderBy('name_sl')
            ->get();

        $total = Plant::query()->published()->count();

        if ($request->header('HX-Request')) {
            return view('plants._results', compact('plants', 'filters', 'total'));
        }

        return view('plants.index', [
            'plants' => $plants,
            'filters' => $filters,
            'total' => $total,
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
        $filters = $this->filters($request);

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

    /**
     * Iz zahteve pobere le nize; sezname (q[]=…) ignorira, namesto da bi strežnik padel.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return [
            'q' => $this->text($request, 'q') ?? '',
            'light' => Light::tryFrom($this->text($request, 'light') ?? '')?->value,
            'water' => Water::tryFrom($this->text($request, 'water') ?? '')?->value,
            'difficulty' => Difficulty::tryFrom($this->text($request, 'difficulty') ?? '')?->value,
            'type' => $this->type($request),
            'indoor' => $request->boolean('indoor'),
        ];
    }

    private function text(Request $request, string $key): ?string
    {
        $value = $request->input($key);

        return is_string($value) ? trim($value) : null;
    }

    private function type(Request $request): ?string
    {
        $type = $this->text($request, 'type');

        return in_array($type, ['sobna', 'zelišče', 'vrtnina', 'grm', 'čebulnica'], true) ? $type : null;
    }
}
