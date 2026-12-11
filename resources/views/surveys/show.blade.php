<x-app-layout>
    <x-slot name="title">{{ $survey->title }}</x-slot>
    @php
        $previous = json_decode(old('answers_json') ?? '{}', true) ?? [];
        $number = 0;
        $choices = static function ($entries) {
            $items = [];
            foreach ($entries ?? [] as $entry) {
                $value = is_array($entry) ? ($entry['value'] ?? $entry['id'] ?? $entry['label'] ?? '') : $entry;
                $label = is_array($entry) ? ($entry['label'] ?? $entry['text'] ?? $value) : $entry;
                if (is_scalar($value) && is_scalar($label) && (string) $value !== '') {
                    $items[] = ['value' => (string) $value, 'label' => (string) $label];
                }
            }
            return $items;
        };
    @endphp
    <div class="survey-page stack">
        <div class="page-head">
            <a class="survey-back" href="{{ route('surveys.index') }}">Back to feed</a>
            <h1>{{ $survey->title }}</h1>
            <p class="muted">By {{ $survey->creator?->name ?? 'Unknown creator' }}</p>
            @if ($survey->description)<p>{{ $survey->description }}</p>@endif
            <p class="survey-identity">{{ $survey->collect_respondent_info
                ? 'Identified response · The creator can see your name, student ID, program, and year.'
                : 'Name hidden in current results · Your program and year are shown.' }}</p>
        </div>
        @if ($survey->user_id === auth()->id())
            <div class="panel stack">
                <p>You created this survey. Only other eligible students can submit answers.</p>
                <a class="btn secondary" href="{{ route('surveys.results', $survey) }}">View results</a>
            </div>
        @else
            <form class="stack" method="POST" action="{{ route('responses.store', $survey) }}" x-data="surveyResponse" @submit="prepare($event)">
                @csrf
                <input type="hidden" name="answers_json" x-ref="answers">
                @error('answers')<p class="notice notice-error" role="alert">{{ $message }}</p>@enderror
                @error('answers_json')<p class="notice notice-error" role="alert">{{ $message }}</p>@enderror
                @foreach ($survey->schema['sections'] ?? [] as $section)
                    <section class="panel stack">
                        @if (!empty($section['title']))<h2>{{ $section['title'] }}</h2>@endif
                        @if (!empty($section['description']))<p class="muted">{{ $section['description'] }}</p>@endif
                        @php
                            $questions = collect($section['questions'] ?? []);
                            if ($survey->shuffle_questions) $questions = $questions->shuffle();
                        @endphp
                        @foreach ($questions as $q)
                            @php
                                $number++;
                                $id = $q['id'];
                                $type = $q['type'];
                                $required = !empty($q['required']);
                                $answer = $previous[$id] ?? null;
                                $grid = in_array($type, ['multiple_choice_grid', 'checkbox_grid'], true);
                            @endphp
                            <fieldset class="survey-question"
                                @unless($grid) data-answer-group data-question="{{ $id }}" data-required="{{ (int) $required }}" data-label="{{ $q['label'] }}" data-scale="{{ (int) ($type === 'linear_scale') }}" @endunless>
                                <legend>{{ $number }}. {{ $q['label'] }} @if($required)<span class="survey-required">Required</span>@endif</legend>
                                @switch($type)
                                    @case('multiple_choice')
                                    @case('checkboxes')
                                        @foreach ($choices($q['options'] ?? []) as $option)
                                            <label class="survey-check"><input data-answer type="{{ $type === 'checkboxes' ? 'checkbox' : 'radio' }}" name="question_{{ $number }}{{ $type === 'checkboxes' ? '[]' : '' }}" value="{{ $option['value'] }}" @checked(in_array($option['value'], (array) $answer))> {{ $option['label'] }}</label>
                                        @endforeach
                                        @break
                                    @case('dropdown')
                                        <select data-answer aria-label="{{ $q['label'] }}" @required($required)>
                                            <option value="">Select an option</option>
                                            @foreach ($choices($q['options'] ?? []) as $option)
                                                <option value="{{ $option['value'] }}" @selected($answer !== null && (string) $answer === $option['value'])>{{ $option['label'] }}</option>
                                            @endforeach
                                        </select>
                                        @break
                                    @case('linear_scale')
                                        @php
                                            $min = (int) ($q['min'] ?? $q['scale_min'] ?? 1);
                                            $max = (int) ($q['max'] ?? $q['scale_max'] ?? 5);
                                        @endphp
                                        <div class="survey-scale">
                                            @if ($max >= $min && $max - $min <= 10)
                                                @foreach (range($min, $max) as $value)
                                                    <label class="survey-check"><input data-answer type="radio" name="question_{{ $number }}" value="{{ $value }}" @checked($answer !== null && (string) $answer === (string) $value)> {{ $value }}</label>
                                                @endforeach
                                            @else
                                                <input data-answer type="number" inputmode="numeric" min="{{ (int) $min }}" max="{{ (int) $max }}" step="1" aria-label="{{ $q['label'] }}" value="{{ $answer !== '' ? (int) $answer : '' }}" @required($required)>
                                            @endif
                                        </div>
                                        @if (!empty($q['min_label']) || !empty($q['max_label']))
                                            <p class="muted survey-scale-label">{{ $min }} · {{ $q['min_label'] ?? '' }} &nbsp; / &nbsp; {{ $max }} · {{ $q['max_label'] ?? '' }}</p>
                                        @endif
                                        @break
                                    @case('multiple_choice_grid')
                                    @case('checkbox_grid')
                                        @foreach ($choices($q['rows'] ?? []) as $row)
                                            @php($rowIndex = $loop->index)
                                            <fieldset class="survey-grid-row" data-answer-group data-question="{{ $id }}" data-grid-row="{{ $row['value'] }}"
                                                data-required="{{ (int) $required }}" data-label="{{ $q['label'] }} · {{ $row['label'] }}">
                                                <legend>{{ $row['label'] }}</legend>
                                                <div class="survey-choices">
                                                    @foreach ($choices($q['columns'] ?? $q['options'] ?? []) as $column)
                                                        <label class="survey-check"><input data-answer type="{{ $type === 'checkbox_grid' ? 'checkbox' : 'radio' }}" name="question_{{ $number }}_{{ $rowIndex }}{{ $type === 'checkbox_grid' ? '[]' : '' }}" value="{{ $column['value'] }}" @checked(in_array($column['value'], (array) ($answer[$row['value']] ?? [])))> {{ $column['label'] }}</label>
                                                    @endforeach
                                                </div>
                                            </fieldset>
                                        @endforeach
                                        @break
                                    @case('paragraph')
                                        <textarea data-answer rows="4" aria-label="{{ $q['label'] }}" @required($required)>{{ $answer }}</textarea>
                                        @break
                                    @default
                                        <input data-answer type="{{ in_array($type, ['date', 'time'], true) ? $type : 'text' }}" aria-label="{{ $q['label'] }}" value="{{ $answer }}" @required($required)>
                                @endswitch
                            </fieldset>
                        @endforeach
                    </section>
                @endforeach
                <p class="survey-error" role="alert" x-show="error" x-text="error" x-cloak></p>
                <div><button class="btn" type="submit" disabled :disabled="false">Submit answers</button></div>
                <noscript>Enable JavaScript to submit your answers.</noscript>
            </form>
        @endif
    </div>
</x-app-layout>
