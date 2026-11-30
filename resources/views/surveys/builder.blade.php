@php
    $schema = json_decode(old('schema_json') ?? 'null', true) ?? $survey?->schema;
    $audiences = [
        'target_programs' => ['Programs', ['ALL' => 'All programs', 'BSIT' => 'BSIT', 'BTLED' => 'BTLED', 'BSENT' => 'BSENT']],
        'target_year_levels' => ['Year levels', ['ALL' => 'All years', 1 => 'Year 1', 2 => 'Year 2', 3 => 'Year 3', 4 => 'Year 4']],
    ];
@endphp
<div class="survey-page stack">
    <div class="page-head">
        <a class="survey-back" href="{{ route('inbox.my-surveys') }}">My surveys</a>
        <h1>{{ $survey ? 'Edit survey' : 'Create a survey' }}</h1>
        <p class="muted">{{ $survey ? 'Update your questions and audience.' : 'Choose your audience, build your questions, and submit your survey for review.' }}</p>
    </div>
    <form class="stack" method="POST" action="{{ $survey ? route('surveys.update', $survey) : route('surveys.store') }}"
          x-data="surveyBuilder" data-schema="{{ json_encode($schema) }}" @submit="prepare($event)">
        @csrf
        @if ($survey) @method('PATCH') @endif
        <section class="panel stack">
            <h2>Survey details</h2>
            <label class="field">Title
                <input name="title" value="{{ old('title', $survey?->title) }}" required maxlength="255" placeholder="What is your survey about?">
            </label>
            <label class="field"><span>Description <span class="muted">(optional)</span></span>
                <textarea name="description" rows="3" placeholder="Tell students why you’re asking.">{{ old('description', $survey?->description) }}</textarea>
            </label>
        </section>
        <section class="panel stack">
            <h2>Audience and settings</h2>
            @foreach ($audiences as $name => [$caption, $options])
                @php($selected = array_map('strval', (array) old($name, session()->hasOldInput() ? [] : ($survey?->{$name} ?? ['ALL']))))
                <fieldset data-audience class="survey-audience">
                    <legend>{{ $caption }}</legend>
                    <div class="survey-choices">
                        @foreach ($options as $value => $label)
                            <label><input type="checkbox" name="{{ $name }}[]" value="{{ $value }}" @checked(in_array((string) $value, $selected, true)) @change="chooseAudience($event)"> {{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <div class="survey-pair">
                <label class="field"><span>Response target <span class="muted">(optional)</span></span>
                    <input type="number" name="target_respondents" min="1" value="{{ old('target_respondents', $survey?->target_respondents) }}">
                </label>
                <label class="field"><span>Deadline (UTC) <span class="muted">(optional)</span></span>
                    <input type="datetime-local" name="deadline_at" value="{{ old('deadline_at', $survey?->deadline_at?->format('Y-m-d\TH:i')) }}">
                </label>
            </div>
            <input type="hidden" name="shuffle_questions" value="0">
            <label class="survey-check"><input type="checkbox" name="shuffle_questions" value="1" @checked(old('shuffle_questions', $survey?->shuffle_questions))> Shuffle questions within each section</label>
            <input type="hidden" name="collect_respondent_info" value="0">
            <label class="survey-check"><input type="checkbox" name="collect_respondent_info" value="1" @checked(old('collect_respondent_info', $survey?->collect_respondent_info))> Show respondent names and student IDs in results</label>
        </section>
        <input type="hidden" name="schema_json" x-ref="schema">
        <template x-for="(section, si) in sections" :key="section.key">
            <section class="panel stack">
                <div class="survey-line">
                    <h2 x-text="'Section ' + (si + 1)"></h2>
                    <button type="button" class="survey-remove" x-show="sections.length > 1" @click="sections.splice(si, 1)">Remove section</button>
                </div>
                <label class="field">Section title
                    <input x-model="section.title" required placeholder="Section title">
                </label>
                <label class="field"><span>Section instructions <span class="muted">(optional)</span></span>
                    <textarea rows="2" x-model="section.description"></textarea>
                </label>
                <template x-for="(q, qi) in section.questions" :key="q.key">
                    <fieldset class="survey-editor stack">
                        <legend x-text="'Question ' + (qi + 1)"></legend>
                        <label class="field">Question
                            <input required x-model="q.label" placeholder="Write your question">
                        </label>
                        <label class="field">Answer type
                            <select x-model="q.type">
                                <template x-for="(label, type) in types" :key="type">
                                    <option :value="type" x-text="label" :selected="q.type === type"></option>
                                </template>
                            </select>
                        </label>
                        <template x-for="group in groups(q.type)" :key="group">
                            <fieldset class="survey-options">
                                <legend x-text="groupLabels[group]"></legend>
                                <template x-for="(item, oi) in q[group]" :key="item.key">
                                    <div class="survey-line">
                                        <input x-model="item.label" required :aria-label="groupLabels[group] + ' item ' + (oi + 1)">
                                        <button type="button" class="survey-remove" :disabled="q[group].length === 1" :aria-label="'Remove ' + groupLabels[group] + ' item ' + (oi + 1)" @click="q[group].splice(oi, 1)">Remove</button>
                                    </div>
                                </template>
                                <button type="button" class="survey-add" @click="addItem(q[group])" x-text="addLabels[group]"></button>
                            </fieldset>
                        </template>
                        <template x-if="q.type === 'linear_scale'">
                            <div class="survey-pair">
                                <label class="field">Minimum<input type="number" step="1" x-model.number="q.min" required></label>
                                <label class="field">Maximum<input type="number" step="1" :min="Number(q.min) + 1" x-model.number="q.max" required></label>
                                <label class="field">Minimum label<input x-model="q.min_label"></label>
                                <label class="field">Maximum label<input x-model="q.max_label"></label>
                            </div>
                        </template>
                        <div class="survey-line">
                            <label class="survey-check"><input type="checkbox" x-model="q.required"> Required</label>
                            <button type="button" class="survey-remove" x-show="section.questions.length > 1" @click="section.questions.splice(qi, 1)">Remove question</button>
                        </div>
                    </fieldset>
                </template>
                <button type="button" class="btn secondary" @click="addQuestion(section)">Add question</button>
            </section>
        </template>
        <div class="survey-line survey-actions">
            <button type="button" class="btn secondary" @click="addSection()">Add section</button>
            <button type="submit" class="btn" disabled :disabled="false">{{ $survey ? 'Save changes' : 'Submit for review' }}</button>
        </div>
        <p class="survey-error" x-ref="error" x-show="error" x-text="error" role="alert" tabindex="-1" x-cloak></p>
        <noscript>Enable JavaScript to build a survey.</noscript>
    </form>
</div>
