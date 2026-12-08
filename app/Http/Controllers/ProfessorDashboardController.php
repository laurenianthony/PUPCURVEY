<?php

namespace App\Http\Controllers;

use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $professor = $request->user()->professor;

        abort_unless($professor, 403);

        $transactions = WalletTransaction::query()
            ->with('user')
            ->where('professor_id', $professor->id)
            ->where('type', 'prof_redemption')
            ->latest()
            ->paginate(15);

        return view('professor.dashboard', compact('professor', 'transactions'));
    }

    public function verify(Request $request, WalletTransaction $transaction): RedirectResponse
    {
        $professor = $request->user()->professor;

        abort_unless(
            $professor && $transaction->professor_id === $professor->id,
            403,
        );

        abort_unless($transaction->type === 'prof_redemption', 404);

        $transaction->forceFill(['verified_at' => now()])->save();

        return back()->with('success', 'Redemption verified.');
    }
}
