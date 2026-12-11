@props(['survey', 'href' => null, 'showReward' => true, 'answered' => false])
@php($elementClass = 'feed-card'.($answered ? ' is-answered' : ''))
@php($creatorName = $survey->creator?->name ?? 'Unknown creator')

@if ($href)
<a class="{{ $elementClass }}" href="{{ $href }}">
    @else
    <article class="{{ $elementClass }}">
        @endif
        <div class="feed-card-body">
            <div class="feed-author">
                <span class="feed-author-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($creatorName, 0, 1)) }}</span>
                <span class="feed-author-copy">
                    <strong>{{ $creatorName }}</strong>
                    <span>Research survey · {{ $survey->created_at?->timezone('Asia/Manila')->diffForHumans() }}</span>
                </span>
                @if ($survey->is_demo)
                <span class="sample-badge">Sample</span>
                @endif
            </div>
            <h2>{{ $survey->title }}</h2>
            @if (filled($survey->description))
            <p class="feed-description">{{ \Illuminate\Support\Str::limit($survey->description, 190) }}</p>
            @endif
            <div class="feed-tags" aria-label="Survey audience">
                @foreach ($survey->target_programs ?? [] as $program)
                <span>{{ $program === 'ALL' ? 'All programs' : $program }}</span>
                @endforeach
                @foreach ($survey->target_year_levels ?? [] as $yearLevel)
                <span>{{ $yearLevel === 'ALL' ? 'All year levels' : 'Year '.$yearLevel }}</span>
                @endforeach
            </div>
        </div>
        <div class="feed-card-footer">
            <span class="feed-response-count">
                <x-ui-icon name="results" class="icon" />
                {{ $survey->responses_count }} {{ \Illuminate\Support\Str::plural('response', $survey->responses_count) }}
            </span>
            @if ($answered)
            <span class="pill">Answered</span>
            @else
            <span class="feed-availability {{ $survey->isAcceptingResponses() ? 'is-open' : 'is-closed' }}">
                {{ $survey->isAcceptingResponses() ? 'Open' : 'Closed' }}
            </span>
            @endif
            @if ($showReward && ! $answered)
            <span class="reward">+1 pt</span>
            @endif
            @if ($href)
            <span class="feed-card-action">View details <x-ui-icon name="chevron-right" class="icon" /></span>
            @endif
        </div>
        @if ($href)
</a>
@else
</article>
@endif
