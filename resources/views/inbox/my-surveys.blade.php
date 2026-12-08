<x-app-layout>
    <x-slot:title>My surveys</x-slot:title>
    @php
        $activeCount = $surveys->filter(fn ($survey) => $survey->status === 'pending_review' || ($survey->status === 'approved' && ! $survey->is_closed))->count();
        $restricted = auth()->user()->status === 'restricted';
    @endphp
    <header class="page-head">
        <div>
            <h1>My surveys</h1>
            <p class="lead">{{ $activeCount }} of 2 open or pending survey slots in use.</p>
        </div>
        @if (! $restricted && $activeCount < 2)
            <a class="btn gold" href="{{ route('surveys.create') }}">Create survey</a>
        @endif
    </header>

    @if ($restricted)
        <p class="panel muted">Survey creation is restricted for your account.</p>
    @endif

    <form method="GET" action="{{ route('inbox.index') }}" class="panel stack" aria-label="Filter my surveys">
        <div class="fields">
            <label class="field">
                <span>Approval status</span>
                <select name="approval">
                    <option value="">All approval statuses</option>
                    <option value="approved" @selected(request('approval') === 'approved')>Approved</option>
                    <option value="pending" @selected(request('approval') === 'pending')>Pending review</option>
                    <option value="rejected" @selected(request('approval') === 'rejected')>Rejected</option>
                </select>
            </label>
            <label class="field">
                <span>Survey state</span>
                <select name="state">
                    <option value="">All states</option>
                    <option value="open" @selected(request('state') === 'open')>Open</option>
                    <option value="closed" @selected(request('state') === 'closed')>Closed</option>
                    <option value="quota_reached" @selected(request('state') === 'quota_reached')>Quota reached</option>
                </select>
            </label>
        </div>
        <div class="row">
            <button class="btn gold" type="submit">Apply filters</button>
            <a class="btn secondary" href="{{ route('inbox.index') }}">Clear filters</a>
        </div>
    </form>

    <div class="stack">
        @forelse ($surveys as $survey)
            @php
                $status = match (true) {
                    $survey->status === 'pending_review' => 'Pending review',
                    $survey->status === 'rejected' => 'Rejected',
                    $survey->deadline_at?->isPast() === true => 'Deadline passed',
                    $survey->target_respondents !== null && $survey->responses_count >= $survey->target_respondents => 'Target reached',
                    $survey->is_closed => 'Closed',
                    $survey->status === 'approved' => 'Open',
                    default => (string) str($survey->status)->headline(),
                };
            @endphp
            <article class="panel stack">
                <div class="inbox-split">
                    <h2>{{ $survey->title }}</h2>
                    <span class="pill inbox-state" data-state="{{ $status }}">{{ $status }}</span>
                </div>
                @if (filled($survey->description))
                    <p class="muted inbox-prose">{{ $survey->description }}</p>
                @endif
                <p class="meta">
                    {{ $survey->responses_count }} {{ $survey->responses_count == 1 ? 'response' : 'responses' }}
                    @if ($survey->target_respondents) · Target {{ $survey->target_respondents }} @endif
                    @if ($survey->deadline_at) · Deadline {{ $survey->deadline_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT @endif
                </p>
                @if ($survey->status === 'rejected' && filled($survey->rejection_reason))
                    <p class="inbox-note"><strong>Review feedback</strong><br>{{ $survey->rejection_reason }}</p>
                @endif
                <div class="row inbox-actions">
                    <a class="btn secondary" href="{{ route('surveys.results', $survey) }}">View results</a>
                    <a class="inbox-link" href="{{ route('surveys.edit', $survey) }}">Edit survey</a>
                    @if ($survey->status === 'approved' && (! $survey->is_closed || ! in_array($status, ['Deadline passed', 'Target reached'])))
                        <form method="POST" action="{{ route('surveys.toggle-close', $survey) }}">
                            @csrf
                            @method('PATCH')
                            <button class="inbox-link" type="submit">{{ $survey->is_closed ? 'Reopen survey' : 'Close survey' }}</button>
                        </form>
                    @endif
                    @if ($survey->responses_count === 0)
                        <form method="POST" action="{{ route('surveys.destroy', $survey) }}" onsubmit="return confirm('Delete this survey permanently?')">
                            @csrf
                            @method('DELETE')
                            <button class="inbox-link" type="submit">Delete survey</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <section class="panel inbox-empty">
                <h2>You haven’t created a survey yet</h2>
                @unless ($restricted)
                    <p class="muted">Create your first survey and submit it for review. You can follow its progress here.</p>
                @endunless
            </section>
        @endforelse
    </div>
</x-app-layout>
