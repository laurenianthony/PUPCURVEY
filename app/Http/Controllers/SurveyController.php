<?php

namespace App\Http\Controllers;

use App\Filament\Resources\SurveyReviewResource;
use App\Models\Survey;
use App\Support\AdminQueueNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SurveyController extends Controller
{
    // Include the trait to enable the authorize() method for permission checks.
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'program' => ['nullable', 'in:ALL,BTLED,BSIT,BSENT'],
            'year_level' => ['nullable', 'in:ALL,1,2,3,4'],
            'status' => ['nullable', 'in:all,unanswered,answered'],
            'availability' => ['nullable', 'in:all,open,closed'],
            'sort' => ['nullable', 'in:latest,deadline,almost_full'],
        ]);

        $query = Survey::query()
            ->with('creator')
            ->withCount('responses')
            ->where('status', 'approved')
            ->where('user_id', '!=', $user->id)
            ->where(function (Builder $query) use ($user): void {
                if (filled($user->program)) {
                    $query->whereJsonContains('target_programs', $user->program);
                } else {
                    $query->whereRaw('1 = 0');
                }

                $query->orWhereJsonContains('target_programs', 'ALL');
            });

        $query->where(function (Builder $query) use ($user): void {
            if ($user->year_level !== null) {
                $query->whereJsonContains('target_year_levels', (int) $user->year_level)
                    ->orWhereJsonContains('target_year_levels', (string) $user->year_level);
            } else {
                $query->whereRaw('1 = 0');
            }

            $query->orWhereJsonContains('target_year_levels', 'ALL');
        });

        // Count surveys that are currently open and available to the user.
        $availableSurveyCount = (clone $query)
            ->whereRaw('is_closed IS FALSE')
            ->where(fn(Builder $query) => $query
                ->whereNull('deadline_at')
                ->orWhere('deadline_at', '>', now()))
            ->where(fn(Builder $query) => $query
                ->whereNull('target_respondents')
                ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'))
            ->count();

        // Count how many surveys the user has already answered.
        $completedSurveyCount = $user->responses()->count();

        // Apply the search filter.
        if (filled($filters['search'] ?? null)) {
            $search = mb_strtolower($filters['search']);
            $query->where(function (Builder $query) use ($search): void {
                $pattern = '%' . $search . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$pattern]);
            });
        }

        // Apply the program filter.
        if (filled($filters['program'] ?? null)) {
            $program = $filters['program'];
            $query->where(function (Builder $query) use ($program): void {
                $query->whereJsonContains('target_programs', $program);

                if ($program !== 'ALL') {
                    $query->orWhereJsonContains('target_programs', 'ALL');
                }
            });
        }

        // Apply the year level filter.
        if (filled($filters['year_level'] ?? null)) {
            $yearLevel = $filters['year_level'];
            $query->where(function (Builder $query) use ($yearLevel): void {
                if ($yearLevel === 'ALL') {
                    $query->whereJsonContains('target_year_levels', 'ALL');

                    return;
                }

                $query->whereJsonContains('target_year_levels', (int) $yearLevel)
                    ->orWhereJsonContains('target_year_levels', $yearLevel)
                    ->orWhereJsonContains('target_year_levels', 'ALL');
            });
        }

        // Filter by whether the user has answered the survey or not.
        $status = $filters['status'] ?? 'unanswered';
        if ($status === 'unanswered') {
            $query->whereDoesntHave('responses', fn(Builder $responses) => $responses->where('user_id', $user->id));
        } elseif ($status === 'answered') {
            $query->whereHas('responses', fn(Builder $responses) => $responses->where('user_id', $user->id));
        }

        // Filter by whether the survey is still open or already closed.
        $now = now();
        $availability = $filters['availability'] ?? 'open';
        if ($availability === 'open') {
            $query->whereRaw('is_closed IS FALSE')
                ->where(fn(Builder $query) => $query
                    ->whereNull('deadline_at')
                    ->orWhere('deadline_at', '>', $now))
                ->where(fn(Builder $query) => $query
                    ->whereNull('target_respondents')
                    ->orWhereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) < surveys.target_respondents'));
        } elseif ($availability === 'closed') {
            $query->where(function (Builder $query) use ($now): void {
                $query->whereRaw('is_closed IS TRUE')
                    ->orWhere('deadline_at', '<=', $now)
                    ->orWhere(function (Builder $query): void {
                        $query->whereNotNull('target_respondents')
                            ->whereRaw('(SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) >= surveys.target_respondents');
                    });
            });
        }

        // Apply the sort order.
        match ($filters['sort'] ?? 'latest') {
            'deadline' => $query->orderByRaw('deadline_at IS NULL, deadline_at ASC'),
            'almost_full' => $query
                ->orderByRaw('CASE WHEN surveys.target_respondents IS NULL OR surveys.target_respondents = 0 THEN 0 ELSE (SELECT COUNT(*) FROM responses WHERE responses.survey_id = surveys.id) * 1.0 / surveys.target_respondents END DESC')
                ->latest(),
            default => $query->latest(),
        };

        $surveys = $query->paginate(12)->withQueryString();

        return view('surveys.index', compact('surveys', 'availableSurveyCount', 'completedSurveyCount'));
    }

    public function mySurveys(Request $request): View
    {
        // Fetch all surveys created by the authenticated user.
        $surveys = $request->user()->surveys()->withCount('responses')->latest()->get();

        return view('inbox.my-surveys', compact('surveys'));
    }

    public function edit(Request $request, Survey $survey): View
    {
        // Ensure only the creator can edit the survey.
        abort_if($survey->user_id !== $request->user()->id, 403);

        return view('surveys.edit', compact('survey'));
    }

    public function show(Request $request, Survey $survey): View|RedirectResponse
    {
        $user = $request->user();

        // Redirect if the survey is no longer accepting responses.
        if (! $survey->isAcceptingResponses()) {
            return redirect()->route('surveys.index')
                ->with('error', 'This survey is closed or no longer accepting responses.');
        }

        // Redirect if the user is not eligible based on program or year level.
        if (! $survey->isEligibleUser($user)) {
            return redirect()->route('surveys.index')
                ->with('error', 'You do not meet the target Program or Year Level requirements for this survey.');
        }

        // Redirect if the user has already submitted an answer.
        if ($survey->responses()->where('user_id', $user->id)->exists()) {
            return redirect()->route('surveys.index')
                ->with('error', 'You have already answered this survey.');
        }

        return view('surveys.show', compact('survey'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        // Enforce the limit of 2 active or pending surveys per user.
        $activeCount = $request->user()->surveys()
            ->where(fn($query) => $query
                ->where('status', 'pending_review')
                ->orWhere(fn($subquery) => $subquery
                    ->where('status', 'approved')
                    ->whereRaw('is_closed IS FALSE')))
            ->count();

        if ($activeCount >= 2) {
            return redirect()->route('inbox.my-surveys')
                ->with('error', 'You can only have up to 2 active or pending surveys at a time.');
        }

        return view('surveys.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Enforce the limit of 2 active or pending surveys per user.
        $activeCount = $request->user()->surveys()
            ->where(fn($query) => $query
                ->where('status', 'pending_review')
                ->orWhere(fn($subquery) => $subquery
                    ->where('status', 'approved')
                    ->whereRaw('is_closed IS FALSE')))
            ->count();

        if ($activeCount >= 2) {
            return redirect()->route('inbox.my-surveys')
                ->with('error', 'You can only have up to 2 active or pending surveys at a time.');
        }

        // Validate the new survey data.
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_programs' => ['required', 'array', 'min:1'],
            'target_programs.*' => ['in:BSIT,BTLED,BSENT,ALL'],
            'target_year_levels' => ['required', 'array', 'min:1'],
            'target_year_levels.*' => ['in:1,2,3,4,ALL'],
            'schema_json' => ['required', 'json'],
            'target_respondents' => ['nullable', 'integer', 'min:1'],
            'deadline_at' => ['nullable', 'date', 'after:now'],
            'shuffle_questions' => ['boolean'],
            'collect_respondent_info' => ['boolean'],
        ]);

        // Create the survey with a pending review status.
        $survey = $request->user()->surveys()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'target_programs' => $validated['target_programs'],
            'target_year_levels' => $validated['target_year_levels'],
            'schema' => json_decode($validated['schema_json'], true),
            'target_respondents' => $validated['target_respondents'] ?? null,
            'deadline_at' => $validated['deadline_at'] ?? null,
            'shuffle_questions' => $validated['shuffle_questions'] ?? false,
            'collect_respondent_info' => $validated['collect_respondent_info'] ?? false,
            'status' => 'pending_review',
            'is_closed' => false,
        ]);

        // Send a real-time notification to the admin panel for moderation.
        AdminQueueNotification::send(
            title: 'Survey awaiting moderation',
            body: "{$request->user()->name} submitted \"{$survey->title}\" for publication review.",
            url: SurveyReviewResource::getUrl(parameters: [
                'tableFilters' => ['status' => ['value' => 'pending_review']],
            ], panel: 'admin'),
            actionLabel: 'Review survey',
            icon: 'heroicon-o-clipboard-document-check',
        );

        return redirect()->route('inbox.my-surveys');
    }

    public function update(Request $request, Survey $survey): RedirectResponse
    {
        // Ensure only the creator can update the survey.
        abort_if($survey->user_id !== $request->user()->id, 403);

        // Validate the updated survey data.
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_programs' => ['required', 'array', 'min:1'],
            'target_programs.*' => ['in:BSIT,BTLED,BSENT,ALL'],
            'target_year_levels' => ['required', 'array', 'min:1'],
            'target_year_levels.*' => ['in:1,2,3,4,ALL'],
            'schema_json' => ['required', 'json'],
            'target_respondents' => ['nullable', 'integer', 'min:1'],
            'deadline_at' => ['nullable', 'date'],
            'shuffle_questions' => ['boolean'],
            'collect_respondent_info' => ['boolean'],
        ]);

        // Update the survey record.
        $survey->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'target_programs' => $validated['target_programs'],
            'target_year_levels' => $validated['target_year_levels'],
            'schema' => json_decode($validated['schema_json'], true),
            'target_respondents' => $validated['target_respondents'] ?? null,
            'deadline_at' => $validated['deadline_at'] ?? null,
            'shuffle_questions' => $validated['shuffle_questions'] ?? false,
            'collect_respondent_info' => $validated['collect_respondent_info'] ?? false,
        ]);

        return redirect()->route('inbox.my-surveys');
    }

    public function destroy(Survey $survey): RedirectResponse
    {
        // Authorize the deletion based on the survey policy.
        $this->authorize('delete', $survey);

        $survey->delete();

        return redirect()->route('inbox.my-surveys');
    }

    public function toggleClose(Request $request, Survey $survey): RedirectResponse
    {
        // Authorize the close/open action based on the survey policy.
        $this->authorize('close', $survey);

        // Toggle the closed status of the survey.
        $survey->update(['is_closed' => ! $survey->is_closed]);

        return redirect()->back();
    }
}
