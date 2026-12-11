@php($user = auth()->user())
<!-- Sidebar overlay scrim shown when sidebar is open on mobile -->
<button class="sidebar-scrim" type="button" x-cloak x-show="sidebarOpen"
    aria-label="Close navigation menu" @click="sidebarOpen = false"></button>
<aside class="workspace-sidebar" id="workspace-sidebar"
    :class="{ 'is-open': sidebarOpen, 'is-collapsed': sidebarCollapsed }">
    <!-- Sidebar brand button that toggles sidebar collapse/expand -->
    <button class="sidebar-brand" type="button"
        :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
        :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
        @click="toggleSidebar">
        <x-brand />
    </button>

    <p class="sidebar-label">Workspace</p>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <!-- Professor-only navigation links -->
        @if ($user->role === 'professor')
            <a class="sidebar-link" @if(request()->routeIs('professor.dashboard')) aria-current="page" @endif
                href="{{ route('professor.dashboard') }}" aria-label="Professor dashboard" title="Professor dashboard">
                <x-ui-icon name="results" class="icon" /><span class="sidebar-link-label">Dashboard</span>
            </a>
            <a class="sidebar-link" @if(request()->routeIs('professor.surveys.*')) aria-current="page" @endif
                href="{{ route('professor.surveys.index') }}" aria-label="Survey feed" title="Survey feed">
                <x-ui-icon name="survey" class="icon" /><span class="sidebar-link-label">Survey feed</span>
            </a>
        @else
            <!-- Student-only navigation links -->
            <a class="sidebar-link" @if(request()->routeIs('surveys.index','surveys.show','surveys.create')) aria-current="page" @endif
                href="{{ route('surveys.index') }}" aria-label="Survey feed" title="Survey feed">
                <x-ui-icon name="survey" class="icon" /><span class="sidebar-link-label">Survey feed</span>
            </a>
            <a class="sidebar-link" @if(request()->routeIs('inbox.index','inbox.my-surveys','surveys.results','surveys.edit')) aria-current="page" @endif
                href="{{ route('inbox.my-surveys') }}" aria-label="My surveys" title="My surveys">
                <!-- Document list icon used instead of inbox for "My surveys" link -->
                <x-ui-icon name="document-list" class="icon" /><span class="sidebar-link-label">My surveys</span>
            </a>
            <a class="sidebar-link" @if(request()->routeIs('inbox.wallet')) aria-current="page" @endif
                href="{{ route('inbox.wallet') }}" aria-label="Wallet" title="Wallet">
                <x-ui-icon name="wallet" class="icon" /><span class="sidebar-link-label">Wallet</span>
            </a>
        @endif
    </nav>

    @if ($user->role !== 'professor')
        <a class="sidebar-wallet" href="{{ route('inbox.wallet') }}" title="Available points: {{ number_format($currentWalletBalance ?? $user->wallet_balance) }}">
            <span class="sidebar-wallet-icon"><x-ui-icon name="wallet" class="icon" /></span>
            <span class="sidebar-wallet-copy"><small>Available points</small><strong>{{ number_format($currentWalletBalance ?? $user->wallet_balance) }} {{ \Illuminate\Support\Str::plural('pt', abs((int) ($currentWalletBalance ?? $user->wallet_balance))) }}</strong></span>
            <span class="sidebar-wallet-arrow" aria-hidden="true">›</span>
        </a>
    @endif
</aside>
