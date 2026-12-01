@props(['id', 'name', 'autocomplete' => 'new-password'])

<div class="password-control">
    <input id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}" {{ $attributes }}>
    {{-- Keep the control icon-only while exposing its purpose to assistive technology. --}}
    <button class="password-toggle" type="button" aria-label="Show password" aria-controls="{{ $id }}" aria-pressed="false" data-password-toggle>
        <svg viewBox="0 0 24 24" aria-hidden="true" data-eye-open>
            <path d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z"></path>
            <circle cx="12" cy="12" r="2.5"></circle>
        </svg>
        <svg viewBox="0 0 24 24" aria-hidden="true" data-eye-closed hidden>
            <path d="M3 3l18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.25 0 9.75 6 9.75 6a15.4 15.4 0 0 1-3.1 3.7M6.2 6.4C3.7 8.1 2.25 12 2.25 12s3.5 6 9.75 6c1.2 0 2.3-.25 3.3-.65"></path>
        </svg>
    </button>
</div>
