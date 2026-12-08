<x-app-layout>
    <x-slot:title>Survey feed</x-slot:title>
    @php($student = auth()->user())

    <div class="page-head">
        <div>
            <h1>Survey feed</h1>
            <p class="lead">Showing surveys for {{ $student->program }} - Year {{ $student->year_level }}</p>
        </div>
        @if ($student->status !== 'restricted')
            <a class="btn gold" href="{{ route('surveys.create') }}"><span aria-hidden="true">+</span> Create survey</a>
        @endif
    </div>

    @if ($student->status === 'restricted')
        <p class="notice">You can answer surveys. Creating surveys and redeeming points are restricted on your account.</p>
    @endif

    <form method="GET" action="{{ route('surveys.index') }}" class="panel stack" aria-label="Filter surveys">
        <div class="fields">
            <label class="field">
                <span>Search</span>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Survey title or description">
            </label>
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
                    <option value="unanswered" @selected(request('status', 'unanswered') === 'unanswered')>Unanswered</option>
                    <option value="answered" @selected(request('status') === 'answered')>Answered</option>
                </select>
            </label>
            <label class="field">
                <span>Availability</span>
                <select name="availability">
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
        <div class="row">
            <button class="btn gold" type="submit">Apply filters</button>
            <a class="btn secondary" href="{{ route('surveys.index') }}">Clear filters</a>
        </div>
    </form>

    <div class="feed-list">
        @forelse ($surveys as $survey)
            @if (request('status', 'unanswered') === 'answered')
                <article class="feed-card" aria-label="Answered survey: {{ $survey->title }}">
            @else
                <a class="feed-card" href="{{ route('surveys.show', $survey) }}">
            @endif
                <div>
                    <h2>{{ $survey->title }}</h2>
                    <p class="meta">
                        By {{ $survey->creator->name }} - {{ $survey->responses_count }} responses -
                        {{ $survey->collect_respondent_info ? 'Identified response' : 'Name hidden in current results' }}
                    </p>
                </div>
                @if (request('status', 'unanswered') === 'answered')
                    <span class="pill">Answered</span>
                @else
                    <span class="reward">+1 pt</span>
                @endif
            @if (request('status', 'unanswered') === 'answered')
                </article>
            @else
                </a>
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
