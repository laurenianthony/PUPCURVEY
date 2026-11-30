<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('pupulse-mark.svg') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Student surveys' }} · PUPulse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="account-page {{ request()->routeIs('login', 'register') ? 'account-glass' : '' }} {{ request()->routeIs('home') ? 'account-home' : '' }}">
    <a class="account-skip" href="#main-content">Skip to content</a>
    <header class="account-bar">
        <nav class="account-nav" aria-label="Guest navigation">
            <a href="{{ route('home') }}" aria-label="PUPulse home"><x-brand /></a>
            <span class="account-campus">PUP Calauan</span>
        </nav>
    </header>
    <main id="main-content" class="account-stage">
        <div class="account-art" aria-hidden="true">
            <i class="account-fold fold-left"></i><i class="account-fold fold-right"></i>
        </div>
        <article class="account-card {{ request()->routeIs('register') ? 'account-register' : '' }}">
            @isset($brandPanel)
                <aside class="register-brand">{{ $brandPanel }}</aside>
            @endisset
            <div class="account-card-content">
            <header class="account-heading">
                <h1>{{ $title ?? 'Student surveys' }}</h1>
                @isset($intro)<p>{{ $intro }}</p>@endisset
            </header>
            <x-notices />
            {{ $slot }}
            </div>
        </article>
    </main>
</body>
</html>
