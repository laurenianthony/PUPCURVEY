<?php

namespace App\Http\Controllers;

use App\Models\WalletTransaction;
use App\Models\Survey;
use App\Notifications\PointsRedeemedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfessorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Retrieve the professor record associated with the authenticated user.
        $professor = $request->user()->professor;

        // Deny access if the authenticated user does not have a professor profile.
        abort_unless($professor, 403);

        // Base query for the professor's redemption transactions.
        $redemptionQuery = WalletTransaction::query()
            ->where('professor_id', $professor->id)
            ->where('type', 'prof_redemption');

        // Count pending redemptions awaiting verification.
        $pendingRedemptionsCount = (clone $redemptionQuery)
            ->whereNull('verified_at')
            ->count();
        // Count redemptions that have already been verified.
        $verifiedRedemptionsCount = (clone $redemptionQuery)
            ->whereNotNull('verified_at')
            ->count();
        // Calculate the total absolute amount of points redeemed.
        $pointsRedeemed = (int) (clone $redemptionQuery)
            ->sum(DB::raw('ABS(amount)'));
        // Validate and capture the optional redemption status filter.
        $redemptionStatus = $request->validate([
            'redemption_status' => ['nullable', 'in:pending,verified'],
        ])['redemption_status'] ?? null;
        // Apply the redemption status filter to the base query.
        $filteredRedemptions = clone $redemptionQuery;
        if ($redemptionStatus === 'pending') {
            $filteredRedemptions->whereNull('verified_at');
        } elseif ($redemptionStatus === 'verified') {
            $filteredRedemptions->whereNotNull('verified_at');
        }
        // Fetch paginated redemptions with related users.
        $redemptions = $filteredRedemptions
            ->with('user')
            ->latest()
            ->paginate(15);

        // Render the professor dashboard view with all required statistics.
        return view('professor.dashboard', compact(
            'professor',
            'redemptions',
            'redemptionStatus',
            'pendingRedemptionsCount',
            'verifiedRedemptionsCount',
            'pointsRedeemed',
        ));
    }

    public function surveys(Request $request): View
    {
        // Fetch published surveys, including response counts and the creator.
        $surveys = Survey::query()
            ->with('creator')
            ->withCount('responses')
            ->where('status', 'approved')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Render the survey list for professors.
        return view('professor.surveys.index', compact('surveys'));
    }

    public function showSurvey(Survey $survey): View
    {
        // Restrict survey viewing to approved surveys only.
        abort_unless($survey->status === 'approved', 404);

        // Render the individual survey details for professors.
        return view('professor.surveys.show', compact('survey'));
    }

    public function verify(Request $request, WalletTransaction $transaction): RedirectResponse
    {
        // Retrieve the professor profile of the authenticated user.
        $professor = $request->user()->professor;

        // Ensure the professor exists and owns the transaction being verified.
        abort_unless(
            $professor && $transaction->professor_id === $professor->id,
            403,
        );

        // Ensure the transaction is of the redemption type.
        abort_unless($transaction->type === 'prof_redemption', 404);

        // Lock the redemption row so repeated or concurrent verification requests notify only once.
        $newlyVerified = DB::transaction(function () use ($transaction, $professor): bool {
            $lockedTransaction = WalletTransaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransaction->verified_at !== null) {
                return false;
            }

            $lockedTransaction->forceFill(['verified_at' => now()])->save();

            $points = abs((int) $lockedTransaction->amount);
            $pointsLabel = $points === 1 ? 'pt' : 'pts';

            $lockedTransaction->user?->notify(new PointsRedeemedNotification(
                title: 'Points redeemed',
                message: "Your {$points} {$pointsLabel} redemption with {$professor->name} was verified.",
                url: route('inbox.wallet', absolute: false),
            ));

            return true;
        });

        // Redirect back to the previous page.
        return back();
    }
}
