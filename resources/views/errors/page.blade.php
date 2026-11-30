@php
    $code = $exception->getStatusCode();
    [$heading, $detail] = match ($code) {
        401 => ['Sign in to continue', 'This page requires a signed-in account.'],
        403 => ['Access denied', 'Your account does not have permission to open this page.'],
        404 => ['Page not found', 'The link may be out of date, or the page may have moved.'],
        405 => ['Action unavailable', 'Open the page again and use the actions shown there.'],
        419 => ['Your session expired', 'Open the form again before submitting it. You may need to sign in again.'],
        422 => ['Check your submission', 'Review your entries and submit the form again.'],
        429 => ['Too many requests', 'Please wait a moment before trying again.'],
        500 => ['Something went wrong', 'PUPulse could not finish your request. Please try again later.'],
        503 => ['Temporarily unavailable', 'PUPulse is currently unavailable. Please check back later.'],
        default => $code >= 500
            ? ['Service unavailable', 'PUPulse could not finish this request. Please try again later.']
            : ['Request unavailable', 'This request could not be completed. Return home to continue.'],
    };
@endphp
<!doctype html>
<html lang="en">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('pupulse-mark.svg') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · {{ $heading }} · PUPulse</title>
    <link rel="stylesheet" href="{{ asset('css/error-page.css') }}">
</head>
<body>
    <header><a href="{{ url('/') }}" aria-label="PUPulse home">PUPulse</a></header>
    <main>
        <p class="code">Error {{ $code }}</p>
        <h1>{{ $heading }}</h1>
        <p>{{ $detail }}</p>
        <nav aria-label="Recovery options">
            <a href="{{ url('/') }}">Return home</a>
            @if (in_array($code, [401, 419], true))
                <a href="{{ request()->is('admin', 'admin/*') ? url('/admin/login') : url('/login') }}">Sign in</a>
            @endif
        </nav>
    </main>
</body>
</html>
