<?php

namespace App\Http\Controllers;

use App\Enums\ContributionStatus;
use App\Models\Contribution;
use App\Models\Plant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContributionController extends Controller
{
    public function index(Request $request): View
    {
        return view('contributions.index', [
            'contributions' => $request->user()->contributions()->with('plant')->latest()->get(),
            'handbook' => Plant::query()->published()->orderBy('name_sl')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'min:20', 'max:8000'],
            'plant_id' => [
                'nullable',
                'integer',
                Rule::exists('plants', 'id')->where('published', true),
            ],
        ]);

        $request->user()->contributions()->create($data + ['status' => ContributionStatus::Osnutek]);

        return redirect()->route('contributions.index')->with('status', 'Osnutek je shranjen.');
    }

    public function submit(Request $request, Contribution $contribution): RedirectResponse
    {
        abort_unless($contribution->user_id === $request->user()->id, 403);

        if ($contribution->status !== ContributionStatus::Osnutek) {
            return redirect()->route('contributions.index')->with('status', 'Prispevek je že oddan.');
        }

        $contribution->update(['status' => ContributionStatus::Vpregledu]);

        return redirect()->route('contributions.index')->with('status', 'Prispevek je v pregledu.');
    }

    public function destroy(Request $request, Contribution $contribution): RedirectResponse
    {
        abort_unless($contribution->user_id === $request->user()->id, 403);
        abort_if($contribution->status === ContributionStatus::Vpregledu, 403);

        $contribution->delete();

        return redirect()->route('contributions.index')->with('status', 'Prispevek je izbrisan.');
    }
}
