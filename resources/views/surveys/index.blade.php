<x-app-layout>
    <x-slot:title>Survey feed</x-slot:title>
    @php($student = auth()->user())

    <div class="page-head">
        <div>
            <h1>Survey feed</h1>
            <p class="lead">Showing surveys for {{ $student->program }} - Year {{ $student->year_level }}</p>
        </div>
    </div>

    <section class="workspace-metrics" aria-label="Your survey activity">
        <a class="workspace-metric" href="{{ route('surveys.index') }}">
            <span class="workspace-metric-icon"><x-ui-icon name="survey" class="icon" /></span>
            <div><p>Open surveys for your program</p><strong>{{ number_format($availableSurveyCount) }}</strong></div>
        </a>
        <a class="workspace-metric" href="{{ route('surveys.index', ['status' => 'answered', 'availability' => 'all']) }}">
            <span class="workspace-metric-icon"><x-ui-icon name="results" class="icon" /></span>
            <div><p>Surveys completed</p><strong>{{ number_format($completedSurveyCount) }}</strong></div>
        </a>
        <a class="workspace-metric" href="{{ route('inbox.wallet') }}">
            <span class="workspace-metric-icon"><x-ui-icon name="wallet" class="icon" /></span>
            <div><p>Available points</p><strong>{{ number_format($student->wallet_balance) }}</strong></div>
        </a>
    </section>

    @if ($student->status === 'restricted')
        <p class="notice">You can answer surveys. Creating surveys and redeeming points are restricted on your account.</p>
    @endif

    @php($advancedFiltersActive = request()->filled('program')
        || request()->filled('year_level')
        || request('status', 'unanswered') !== 'unanswered'
        || request('availability', 'open') !== 'open'
        || request('sort', 'latest') !== 'latest')
    <form method="GET" action="{{ route('surveys.index') }}" class="panel survey-filter-panel" aria-label="Filter surveys">
        <div class="survey-filter-controls">
            <label class="field survey-search-field">
                <span>Search surveys</span>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Survey title or description">
            </label>
            <button class="btn gold" type="submit">Search</button>
            <details class="filter-options" @if ($advancedFiltersActive) open @endif>
                <summary><x-ui-icon name="filter" class="icon" /> Filter Options</summary>
                <div class="filter-options-panel">
                    <div class="fields">
                        <label class="field">
                            <span>Program</span>
                            <select name="program">
                                <option value="">Your eligible programs</option>
                                @foreach (['ALL', 'BTLED', 'BSIT', 'BSENT'] as $program)
                                    <option value="{{ $program }}" @selected(request('program') === $program)>{{ $program }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">
                            <span>Year level</span>
                            <select name="year_level">
                                <option value="">Your eligible year level</option>
                                @foreach (['ALL', '1', '2', '3', '4'] as $yearLevel)
                                    <option value="{{ $yearLevel }}" @selected(request('year_level') === $yearLevel)>{{ $yearLevel === 'ALL' ? 'All years' : 'Year '.$yearLevel }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">
                            <span>Response status</span>
                            <select name="status">
                                <option value="all" @selected(request('status') === 'all')>All surveys</option>
                                <option value="unanswered" @selected(request('status', 'unanswered') === 'unanswered')>Unanswered</option>
                                <option value="answered" @selected(request('status') === 'answered')>Answered</option>
                            </select>
                        </label>
                        <label class="field">
                            <span>Availability</span>
                            <select name="availability">
                                <option value="all" @selected(request('availability') === 'all')>All availability</option>
                                <option value="open" @selected(request('availability', 'open') === 'open')>Open</option>
                                <option value="closed" @selected(request('availability') === 'closed')>Closed</option>
                            </select>
                        </label>
                        <label class="field">
                            <span>Sort by</span>
                            <select name="sort">
                                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest</option>
                                <option value="deadline" @selected(request('sort') === 'deadline')>Deadline</option>
                                <option value="almost_full" @selected(request('sort') === 'almost_full')>Almost full</option>
                            </select>
                        </label>
                    </div>
                    <div class="row filter-actions">
                        <a class="btn secondary" href="{{ route('surveys.index') }}">Clear filters</a>
                        <button class="btn gold" type="submit">Apply filters</button>
                    </div>
                </div>
            </details>
        </div>
    </form>

    <div class="feed-list">
        @forelse ($surveys as $survey)
            @if (request('status', 'unanswered') === 'answered')
                <x-survey-feed-card :survey="$survey" :answered="true" />
            @else
                <x-survey-feed-card :survey="$survey" :href="route('surveys.show', $survey)" />
            @endif
        @empty
            <div class="panel empty-state">
                <span class="empty-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <h2>You are all caught up</h2>
                <p class="muted">No surveys match these filters.</p>
            </div>
        @endforelse
    </div>

    {{ $surveys->links() }}
</x-app-layout>
