<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Notifications\PointsRedeemedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(Request $request): View
    {
        // Retrieve the authenticated user.
        $user = $request->user();

        // Fetch only active professors sorted alphabetically for the redemption dropdown.
        $professors = Professor::whereRaw('is_active IS TRUE')->orderBy('name')->get();

        // Retrieve the user's wallet transactions with professor details, paginated by 15.
        $transactions = $user->walletTransactions()->with('professor')->latest()->paginate(15);

        // Render the wallet view with user, professors, and transaction history.
        return view('inbox.wallet', compact('user', 'professors', 'transactions'));
    }

    public function redeem(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validate that the selected professor is active and the points amount is valid.
        $request->validate([
            'professor_id' => ['required', Rule::exists('professors', 'id')->where(fn ($query) => $query->whereRaw('is_active IS TRUE'))],
            'points' => ['required', 'integer', 'min:1'],
        ]);

        $pointsLabel = (int) $request->points === 1 ? 'pt' : 'pts';

        // Process the redemption within a database transaction to ensure data integrity.
        $professor = DB::transaction(function () use ($request, $user, $pointsLabel) {
            // Lock the user row to prevent concurrent balance modifications.
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            // Reject the request if the user has insufficient points.
            if ($lockedUser->wallet_balance < (int) $request->points) {
                throw ValidationException::withMessages([
                    'points' => 'Insufficient wallet balance.',
                ]);
            }

            // Retrieve the selected professor.
            $professor = Professor::findOrFail($request->professor_id);

            // Deduct the redeemed points from the user's wallet.
            $lockedUser->decrement('wallet_balance', (int) $request->points);

            // Log the redemption as a negative wallet transaction.
            WalletTransaction::create([
                'user_id' => $lockedUser->id,
                'professor_id' => $professor->id,
                'type' => 'prof_redemption',
                'amount' => - ((int) $request->points),
                'description' => "Redeemed for {$professor->name}",
            ]);

            // Notify the student that their redemption was successful.
            $lockedUser->notify(new PointsRedeemedNotification(
                title: 'Points redeemed',
                message: "You redeemed {$request->points} {$pointsLabel} for {$professor->name}.",
                url: route('inbox.wallet', absolute: false),
            ));

            // Notify the professor that they have a new redemption to verify.
            $professor->user?->notify(new PointsRedeemedNotification(
                title: 'New points redemption',
                message: "{$lockedUser->name} redeemed {$request->points} {$pointsLabel} with you.",
                url: route('professor.dashboard', absolute: false),
            ));

            return $professor;
        });

        // Redirect the user back to the wallet page.
        return redirect()->back();
    }
}
