<x-app-layout>
    <x-slot:title>{{ $survey->title }}</x-slot:title>
    <div class="survey-detail-page">
        <a class="survey-back" href="{{ route('professor.surveys.index') }}">Back to survey feed</a>
        <article class="panel survey-detail-card">
            <div class="survey-detail-author">
                <span class="feed-author-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($survey->creator?->name ?? 'Unknown creator', 0, 1)) }}</span>
                <div>
                    <p class="eyebrow">Published survey</p>
                    <p class="survey-detail-creator">{{ $survey->creator?->name ?? 'Unknown creator' }}</p>
                </div>
                @if ($survey->is_demo)
                    <span class="sample-badge">Sample</span>
                @endif
            </div>
            <h1>{{ $survey->title }}</h1>
            @if (filled($survey->description))
                <p class="lead">{{ $survey->description }}</p>
            @endif
            <dl class="survey-detail-facts">
                <div><dt>Target programs</dt><dd>{{ implode(', ', $survey->target_programs ?? []) }}</dd></div>
                <div><dt>Year levels</dt><dd>{{ implode(', ', $survey->target_year_levels ?? []) }}</dd></div>
                <div><dt>Responses</dt><dd>{{ number_format($survey->responses_count ?? $survey->responses()->count()) }}</dd></div>
                <div><dt>Availability</dt><dd>{{ $survey->isAcceptingResponses() ? 'Open for responses' : 'Closed to responses' }}</dd></div>
                @if ($survey->deadline_at)
                    <div><dt>Deadline</dt><dd>{{ $survey->deadline_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</dd></div>
                @endif
            </dl>
            <div class="readonly-notice">
                <x-ui-icon name="eye" class="icon" />
                <span>Read-only view. Professor accounts cannot submit or edit survey responses.</span>
            </div>
        </article>

        <section class="survey-detail-questions" aria-label="Survey questions">
            @foreach ($survey->schema['sections'] ?? [] as $sectionIndex => $section)
                <article class="panel survey-detail-section">
                    <p class="eyebrow">Section {{ $sectionIndex + 1 }}</p>
                    <h2>{{ $section['title'] ?? 'Section '.($sectionIndex + 1) }}</h2>
                    @if (filled($section['description'] ?? null))
                        <p class="muted">{{ $section['description'] }}</p>
                    @endif
                    @foreach ($section['questions'] ?? [] as $questionIndex => $question)
                        <div class="survey-detail-question">
                            <h3>{{ $questionIndex + 1 }}. {{ $question['label'] ?? 'Question' }}</h3>
                            <p class="meta">
                                {{ str($question['type'] ?? 'question')->replace('_', ' ')->headline() }}
                                · {{ ! empty($question['required']) ? 'Required' : 'Optional' }}
                            </p>
                            @foreach (['options', 'rows', 'columns'] as $choiceKey)
                                @if (! empty($question[$choiceKey]))
                                    <ul>
                                        @foreach ($question[$choiceKey] as $choice)
                                            <li>{{ is_array($choice) ? ($choice['label'] ?? $choice['value'] ?? '') : $choice }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </article>
            @endforeach
        </section>
    </div>
</x-app-layout>
