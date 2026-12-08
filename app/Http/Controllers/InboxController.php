<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'approval' => ['nullable', 'in:approved,pending,rejected'],
            'state' => ['nullable', 'in:open,closed,quota_reached'],
        ]);

        $query = Survey::query()
            ->withCount('responses')
            ->where('user_id', $request->user()->id);

        if (filled($filters['approval'] ?? null)) {
            $approvalStatus = $filters['approval'] === 'pending'
                ? 'pending_review'
                : $filters['approval'];

            $query->where('status', $approvalStatus);
        }

        $now = now();
        if (($filters['state'] ?? null) === 'open') {
            $query->where('status', 'approved')
                ->where('is_closed', false)
                ->where(fn (Builder $query) => $query
                    ->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>', $now))
                ->where(fn (Builder $query) => $query
                    ->whereNull('target_respondents')
                    ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'));
        } elseif (($filters['state'] ?? null) === 'closed') {
            $query->where(function (Builder $query) use ($now): void {
                $query->where('is_closed', true)
                    ->orWhere('deadline_at', '<=', $now);
            })
                ->where(fn (Builder $query) => $query
                    ->whereNull('target_respondents')
                    ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'));
        } elseif (($filters['state'] ?? null) === 'quota_reached') {
            $query->whereNotNull('target_respondents')
                ->whereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) >= surveys.target_respondents');
        }

        $surveys = $query->latest()->get();

        return view('inbox.my-surveys', compact('surveys'));
    }
}
