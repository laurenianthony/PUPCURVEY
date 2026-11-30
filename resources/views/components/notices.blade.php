@foreach (['success', 'error', 'status'] as $type)
    @if (session($type))
        <div class="notice {{ $type === 'error' ? 'notice-error' : '' }}" role="{{ $type === 'error' ? 'alert' : 'status' }}">
            {{ match(session($type)) {
                'password-updated' => 'Your password has been updated.',
                'verification-link-sent' => 'A new verification link has been sent to your email.',
                default => session($type),
            } }}
        </div>
    @endif
@endforeach
@if ($errors->any())
    <div class="notice notice-error" role="alert">
        <strong>Review the following fields</strong>
        <ul>
            @foreach ($errors->getMessages() as $field => $messages)
                <li id="validation-{{ $loop->index }}" data-error-field="{{ $field }}">{{ implode(' ', $messages) }}</li>
            @endforeach
        </ul>
    </div>
@endif
