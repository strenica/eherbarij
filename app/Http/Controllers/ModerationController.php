<?php

namespace App\Http\Controllers;

use App\Enums\ContributionStatus;
use App\Models\Contribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(): View
    {
        return view('moderation.index', [
            'pending' => Contribution::query()
                ->where('status', ContributionStatus::Vpregledu)
                ->where('author_id', '!=', auth()->id())
                ->with(['author', 'plant'])
                ->oldest()
                ->get(),
            'reviewed' => Contribution::query()
                ->whereIn('status', [ContributionStatus::Objavljeno, ContributionStatus::Zavrnjeno])
                ->with(['author', 'plant'])
                ->latest('reviewed_at')
                ->limit(10)
                ->get(),
        ]);
    }

    public function approve(Request $request, Contribution $contribution): RedirectResponse
    {
        $this->ensureReviewable($request, $contribution);

        $contribution->update([
            'status' => ContributionStatus::Objavljeno,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()->route('moderation.index')->with('status', 'Prispevek je objavljen.');
    }

    public function reject(Request $request, Contribution $contribution): RedirectResponse
    {
        $this->ensureReviewable($request, $contribution);

        $data = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'reason.required' => 'Zavrnitev mora imeti obrazložitev, da avtor ve, kaj popraviti.',
        ]);

        $contribution->update([
            'status' => ContributionStatus::Zavrnjeno,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'rejection_reason' => $data['reason'],
        ]);

        return redirect()->route('moderation.index')->with('status', 'Prispevek je zavrnjen z obrazložitvijo.');
    }

    /**
     * Pregleduje se lahko le prispevek, ki je v pregledu, in nikoli lasten.
     */
    private function ensureReviewable(Request $request, Contribution $contribution): void
    {
        abort_unless($contribution->status === ContributionStatus::Vpregledu, 403);
        abort_if($contribution->user_id === $request->user()->id, 403);
    }
}
