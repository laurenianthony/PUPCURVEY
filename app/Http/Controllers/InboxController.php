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
        // Validate the incoming filter parameters.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'approval' => ['nullable', 'in:all,approved,pending_review,pending,rejected'],
            'state' => ['nullable', 'in:all,open,closed,quota_reached'],
        ]);

        // Start the query by counting responses and limiting it to the authenticated user's surveys.
        $query = Survey::query()
            ->withCount('responses')
            ->where('user_id', $request->user()->id);

        // Apply a case-insensitive search filter on the title and description.
        if (filled($filters['search'] ?? null)) {
            $search = mb_strtolower($filters['search']);
            $query->where(function (Builder $query) use ($search): void {
                $pattern = '%' . $search . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$pattern]);
            });
        }

        // Apply the approval status filter.
        $approval = $filters['approval'] ?? 'all';
        if ($approval !== 'all') {
            // Keep bookmarked links using the earlier "pending" value working.
            $query->where('status', in_array($approval, ['pending', 'pending_review'], true)
                ? 'pending_review'
                : $approval);
        }

        // Apply filters based on the survey's current state (open, closed, or quota reached).
        $now = now();
        if (($filters['state'] ?? 'all') === 'open') {
            // Retrieve surveys that are approved, not closed, before their deadline, and under their quota.
            $query->where('status', 'approved')
                ->whereRaw('is_closed IS FALSE')
                ->where(fn(Builder $query) => $query
                    ->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>', $now))
                ->where(fn(Builder $query) => $query
                    ->whereNull('target_respondents')
                    ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'));
        } elseif (($filters['state'] ?? 'all') === 'closed') {
            // Retrieve surveys that have been manually closed or have passed their deadline.
            $query->where(function (Builder $query) use ($now): void {
                $query->whereRaw('is_closed IS TRUE')
                    ->orWhere('deadline_at', '<=', $now);
            })
                ->where(fn(Builder $query) => $query
                    ->whereNull('target_respondents')
                    ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'));
        } elseif (($filters['state'] ?? 'all') === 'quota_reached') {
            // Retrieve surveys where the response count has met or exceeded the target.
            $query->whereNotNull('target_respondents')
                ->whereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) >= surveys.target_respondents');
        }

        // Fetch the filtered surveys ordered by the newest first.
        $surveys = $query->latest()->get();

        // Render the inbox view with the filtered surveys.
        return view('inbox.my-surveys', compact('surveys'));
    }
}
