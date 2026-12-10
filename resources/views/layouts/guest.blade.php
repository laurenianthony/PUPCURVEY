<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/png" href="{{ asset('pupcurvey-mark.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Student surveys' }} · PUPCurvey</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="account-page {{ request()->routeIs('login', 'register', 'password.request', 'password.reset', 'password.confirm', 'verification.pending') ? 'account-glass' : '' }} {{ request()->routeIs('home') ? 'account-home' : '' }} {{ request()->routeIs('password.request') ? 'account-password-request' : '' }}">
    <a class="account-skip" href="#main-content">Skip to content</a>
    <header class="account-bar">
        <nav class="account-nav" aria-label="Guest navigation">
            <a href="{{ route('home') }}" aria-label="PUPCurvey home"><x-brand /></a>
            <span class="account-campus">PUP Calauan</span>
        </nav>
    </header>
    <main id="main-content" class="account-stage">
        <div class="account-art" aria-hidden="true"></div>
        <article class="account-card {{ request()->routeIs('register') ? 'account-register' : '' }}">
            @isset($brandPanel)
                <aside class="register-brand">{{ $brandPanel }}</aside>
            @endisset
            <div class="account-card-content">
            @php // Show feedback before the page heading so it stays near the top. @endphp
            <x-notices />
            <header class="account-heading">
                <h1>{{ $title ?? 'Student surveys' }}</h1>
                @isset($intro)<p>{{ $intro }}</p>@endisset
            </header>
            {{ $slot }}
            </div>
        </article>
    </main>
</body>
</html>
