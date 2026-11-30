<x-app-layout>
    <x-slot:title>Survey results</x-slot:title>
    @php
        $questions = collect($survey->schema['sections'] ?? [])->pluck('questions')->collapse()->keyBy('id');
        $choiceLabels = static function ($choices) {
            return collect($choices)->mapWithKeys(static function ($choice) {
                if (! is_array($choice)) {
                    return [(string) $choice => $choice];
                }
                $value = $choice['value'] ?? $choice['id'] ?? $choice['label'] ?? '';
                return [(string) $value => $choice['label'] ?? $choice['text'] ?? $value];
            });
        };
    @endphp
    <a class="inbox-link inbox-back" href="{{ route('inbox.my-surveys') }}">Back to my surveys</a>
    <header class="page-head">
        <div>
            <h1>{{ $survey->title }}</h1>
            <p class="lead">Survey results · {{ $individualResponses->count() }} {{ $individualResponses->count() === 1 ? 'response' : 'responses' }}</p>
        </div>
        <a class="btn secondary" href="{{ route('surveys.export-csv', $survey) }}">Export CSV</a>
    </header>

    @if ($individualResponses->isEmpty())
        <section class="panel inbox-empty">
            <h2>No responses yet</h2>
            <p class="muted">Results will appear here after the first submission.</p>
        </section>
    @else
        <div class="stack">
            <nav class="row inbox-actions" aria-label="Results sections">
                <a class="inbox-link" href="#question-summary">Question summary</a>
                <a class="inbox-link" href="#individual-responses">Individual responses</a>
            </nav>
            <section class="stack" aria-labelledby="question-summary">
                <h2 id="question-summary">Question summary</h2>
                @forelse ($summary as $question)
                    <article class="panel stack">
                        <div>
                            <h3>{{ $question['label'] }}</h3>
                            <p class="meta">{{ $question['total_answered'] }} answered</p>
                        </div>
                        @if (! $question['total_answered'])
                            <p class="muted">No answers to this question.</p>
                        @elseif (in_array($question['type'], ['multiple_choice_grid', 'checkbox_grid']))
                            @php
                                $columns = collect($question['counts'])->flatMap(fn ($row) => array_keys($row))->unique()->values();
                            @endphp
                            <div class="inbox-table-wrap" tabindex="0" role="region" aria-label="Answer counts for {{ $question['label'] }}">
                                <table class="inbox-table">
                                    <thead><tr><th scope="col">Row</th>@foreach ($columns as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
                                    <tbody>
                                        @foreach ($question['counts'] as $row => $counts)
                                            <tr>
                                                <th scope="row">{{ $row }}</th>
                                                @foreach ($columns as $column)<td>{{ $counts[$column] ?? 0 }}</td>@endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif (isset($question['counts']))
                            @if (isset($question['weighted_mean']))
                                <p><strong>{{ $question['weighted_mean'] }}</strong> average rating</p>
                            @endif
                            <dl class="inbox-list">
                                @foreach ($question['counts'] as $label => $count)
                                    <div class="inbox-split">
                                        <dt>{{ $label }}</dt>
                                        <dd>{{ is_array($count) ? $count['count'].' ('.$count['percentage'].'%)' : $count }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @elseif (isset($question['entries']))
                            <ul class="inbox-list">
                                @foreach ($question['entries'] as $entry)<li class="inbox-prose">{{ $entry }}</li>@endforeach
                            </ul>
                        @else
                            <p class="muted">See the individual responses below for this question.</p>
                        @endif
                    </article>
                @empty
                    <p class="panel muted">There are no questions in the current survey.</p>
                @endforelse
            </section>
            <section class="stack" aria-labelledby="individual-responses">
                <h2 id="individual-responses">Individual responses</h2>
                @foreach ($individualResponses as $respondent)
                    <details class="panel inbox-response">
                        <summary>
                            <strong>{{ $respondent['name'] ?? 'Respondent' }}</strong>
                            <span class="meta">
                                @if (filled($respondent['student_id'] ?? null)){{ $respondent['student_id'] }} · @endif
                                {{ $respondent['program'] }} · Year {{ $respondent['year_level'] }} · {{ $respondent['submitted_at']?->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT
                            </span>
                        </summary>
                        <dl class="inbox-list">
                            @foreach ($questions->keys()->merge(array_keys($respondent['answers'] ?? []))->unique() as $questionId)
                                @php
                                    $definition = $questions->get($questionId, []);
                                    $answer = $respondent['answers'][$questionId] ?? null;
                                    $isGrid = in_array($definition['type'] ?? '', ['multiple_choice_grid', 'checkbox_grid']);
                                    $labels = $choiceLabels(($isGrid ? ($definition['columns'] ?? null) : null) ?? $definition['options'] ?? []);
                                    $rows = $choiceLabels($definition['rows'] ?? []);
                                @endphp
                                <div>
                                    <dt><strong>{{ $definition['label'] ?? 'Earlier question ('.$questionId.')' }}</strong></dt>
                                    <dd>
                                        @if ($isGrid && is_array($answer) && count($answer))
                                            <dl class="inbox-grid-answers">
                                                @foreach ($answer as $row => $values)
                                                    <div>
                                                        <dt>{{ $rows->get($row, $row) }}</dt>
                                                        <dd>@include('inbox.answer-value', ['answer' => $values])</dd>
                                                    </div>
                                                @endforeach
                                            </dl>
                                        @else
                                            @include('inbox.answer-value', ['answer' => $answer])
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </details>
                @endforeach
            </section>
        </div>
    @endif
</x-app-layout>
