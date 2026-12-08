<header class="sitebar">
    <div class="bar-inner">
        <a class="brand-link" href="{{ route('surveys.index') }}" aria-label="PUPulse survey feed"><x-brand /></a>
        <nav aria-label="Student navigation" class="app-nav">
            <a class="nav-item" @if(request()->routeIs('surveys.index','surveys.show','surveys.create')) aria-current="page" @endif href="{{ route('surveys.index') }}">Surveys</a>
            <a class="nav-item" @if(request()->routeIs('inbox.index','inbox.my-surveys','surveys.results','surveys.edit')) aria-current="page" @endif href="{{ route('inbox.index') }}">Inbox</a>
            <a class="nav-item notification-link" @if(request()->routeIs('notifications.*')) aria-current="page" @endif href="{{ route('notifications.index') }}">Notifications @if ($unreadNotificationsCount > 0)<span class="pill">{{ $unreadNotificationsCount }}</span>@endif</a>
            <a class="balance-link" @if(request()->routeIs('inbox.wallet')) aria-current="page" @endif href="{{ route('inbox.wallet') }}" aria-label="Wallet, {{ $currentWalletBalance }} points"><span class="coin-icon" aria-hidden="true"></span>{{ number_format($currentWalletBalance) }} pts</a>
            <details class="account-menu" x-data @click.outside="$el.open = false" @keydown.escape="$el.open = false; $el.querySelector('summary').focus()">
                <summary aria-label="Account menu">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</summary>
                <div class="account-pop">
                    <strong>{{ auth()->user()->name }}</strong>
                    <a href="{{ route('settings.edit') }}">Settings</a>
                    @php // Give the logout action a clear warning color. @endphp
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="logout-button" type="submit">Log out</button></form>
                </div>
            </details>
        </nav>
    </div>
</header>
