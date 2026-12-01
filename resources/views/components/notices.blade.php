@php // Match each flash category to its corresponding notice color. @endphp
@foreach (['success', 'error', 'warning', 'status'] as $type)
    @if (session($type))
        @php
            $message = match (session($type)) {
                'password-updated' => 'Your password has been updated.',
                'verification-link-sent' => 'A new verification link has been sent to your email.',
                default => session($type),
            };
            $noticeType = $type === 'status' ? 'success' : $type;
        @endphp
        <div class="notice notice-{{ $noticeType }}" role="{{ $noticeType === 'error' ? 'alert' : 'status' }}"
            @if ($message === 'You have signed out.') data-auto-dismiss="4000" @endif>
            {{ $message }}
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
