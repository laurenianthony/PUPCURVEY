@php
    $code = $exception->getStatusCode();
    [$heading, $detail] = match ($code) {
        401 => ['Sign in to continue', 'Please sign in to view this page.'],
        403 => ['Access denied', 'You do not have permission to view this page.'],
        404 => ['Page not found', 'We could not find that page. Check the address or return home.'],
        405 => ['Action unavailable', 'That action is not available here. Return to the page and try again.'],
        419 => ['Your session expired', 'Reload the page and try again. Sign in again if asked.'],
        422 => ['Check your submission', 'Please review your answers and try again.'],
        429 => ['Too many requests', 'Please wait a moment before trying again.'],
        500 => ['Something went wrong', 'We could not complete your request. Please try again later.'],
        503 => ['Temporarily unavailable', 'PUPulse is temporarily unavailable. Please try again later.'],
        default => $code >= 500
            ? ['Service unavailable', 'Please try again later.']
            : ['Request unavailable', 'We could not complete that request. Return home and try again.'],
    };
@endphp
{{-- Keep the guidance friendly while retaining a useful status reference. --}}
<!doctype html>
<html lang="en">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('pupulse-mark.svg') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $heading }} · PUPulse</title>
    @vite('resources/css/error-page.css')
</head>
<body class="error-page">
    <header class="error-header">
        <a class="error-brand" href="{{ url('/') }}" aria-label="PUPulse home">
            <span class="error-brand-mark" aria-hidden="true"><i></i><i></i><i></i></span>
            <span>PUPulse</span>
        </a>
        <span class="error-campus">PUP Calauan</span>
    </header>
    <main class="error-card" aria-labelledby="error-title">
        <div class="error-content">
            <p class="error-code">{{ $code }}</p>
            <p class="error-eyebrow">Here is what you can do</p>
            <h1 id="error-title">{{ $heading }}</h1>
            <p class="error-detail">{{ $detail }}</p>
            <nav class="error-actions" aria-label="Recovery options">
                <a class="error-primary" href="{{ url('/') }}">Return home</a>
                @if (in_array($code, [401, 419], true))
                    <a class="error-secondary" href="{{ request()->is('admin', 'admin/*') ? url('/admin/login') : url('/login') }}">Sign in</a>
                @endif
            </nav>
        </div>
    </main>
    <footer class="error-footer">PUPulse <span aria-hidden="true">·</span> PUP Calauan</footer>
</body>
</html>
