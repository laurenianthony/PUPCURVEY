@if (blank($answer))
    <span class="muted">No answer</span>
@elseif (is_array($answer))
    <ul class="inbox-answer-list">
        @foreach ($answer as $key => $item)
            <li>
                @if (! array_is_list($answer))<strong>{{ $key }}</strong>@endif
                @include('inbox.answer-value', ['answer' => $item])
            </li>
        @endforeach
    </ul>
@else
    <span class="inbox-prose">{{ is_bool($answer) ? ($answer ? 'Yes' : 'No') : $labels->get((string) $answer, $answer) }}</span>
@endif
