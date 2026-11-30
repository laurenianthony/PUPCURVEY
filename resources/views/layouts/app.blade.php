<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('pupulse-mark.svg') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Student workspace' }} · PUPulse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace">
    <a href="#main" class="skip">Skip to content</a>
    @include('layouts.navigation')
    <main id="main" class="student-main">
        <x-notices />
        @isset($header){{ $header }}@endisset
        {{ $slot }}
    </main>
</body>
</html>
