<x-app-layout>
    <x-slot:title>Survey feed</x-slot:title>
    @php
        $student = auth()->user();
        $available = $surveys->reject(fn ($survey) => $survey->user_id === $student->id)->loadMissing('creator');
    @endphp
    <div class="page-head">
        <div><h1>Survey feed</h1><p class="lead">Showing surveys for {{ $student->program }} · Year {{ $student->year_level }}</p></div>
        @if($student->status !== 'restricted')
            <a class="btn gold" href="{{ route('surveys.create') }}"><span aria-hidden="true">+</span> Create survey</a>
        @endif
    </div>
    @if($student->status === 'restricted')
        <p class="notice">You can answer surveys. Creating surveys and redeeming points are restricted on your account.</p>
    @endif
    <div class="feed-list">
        @forelse ($available as $survey)
            <a class="feed-card" href="{{ route('surveys.show', $survey) }}">
                <div><h2>{{ $survey->title }}</h2>
                    <p class="meta">By {{ $survey->creator->name }} <span aria-hidden="true">·</span> {{ $survey->collect_respondent_info ? 'Identified response' : 'Name hidden in current results' }}</p>
                </div>
                <span class="reward">+1 pt</span>
            </a>
        @empty
            <div class="panel empty-state">
                <span class="empty-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <h2>You’re all caught up</h2>
                <p class="muted">New surveys for your program and year will appear here.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
