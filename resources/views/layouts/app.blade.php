<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!-- Count unread notifications for the logged-in user -->
@php($workspaceUnreadCount = auth()->user()->unreadNotifications()->count())
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#800000">
    <link rel="icon" type="image/png" href="{{ asset('pupcurvey-mark.png') }}">
    <title>{{ $title ?? 'Workspace' }} · PUPCurvey</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace">
    <a href="#main" class="skip">Skip to content</a>
    <div class="workspace-shell" x-data="workspaceShell({{ $workspaceUnreadCount }})"
        :class="{ 'is-sidebar-collapsed': sidebarCollapsed }"
        data-notification-user="{{ auth()->id() }}">
        @include('layouts.navigation')
        <div class="workspace-content">
            <header class="workspace-topbar">
                <div class="workspace-topbar-leading">
                <button class="sidebar-toggle mobile-sidebar-toggle" type="button"
                    aria-controls="workspace-sidebar" :aria-expanded="String(sidebarOpen)"
                    :aria-label="sidebarOpen ? 'Close navigation menu' : 'Open navigation menu'"
                    @click="sidebarOpen = !sidebarOpen">
                    <x-ui-icon name="menu" class="icon" x-show="!sidebarOpen" />
                    <x-ui-icon name="close" class="icon" x-show="sidebarOpen" />
                </button>
                <a class="workspace-mobile-brand" href="{{ auth()->user()->role === 'professor' ? route('professor.dashboard') : route('surveys.index') }}" aria-label="PUPCurvey workspace">
                    <x-brand />
                </a>
                </div>

                <div class="workspace-topbar-actions">
                    <!-- Notification bell link - golden accent applied when user role is admin -->
<a class="topbar-notifications {{ auth()->user()->role === 'admin' ? 'topbar-notifications-admin' : '' }}" href="{{ route('notifications.index') }}"
                        :aria-label="'Notifications (' + unreadCount + ' unread)'" title="Notifications">
                        <!-- Golden accent bell icon for admin users -->
                        <x-ui-icon name="bell" class="icon {{ auth()->user()->role === 'admin' ? 'text-gold-500' : '' }}" />
                        <span class="topbar-badge" x-show="unreadCount > 0" x-text="unreadCount"
                            x-cloak>{{ $workspaceUnreadCount > 0 ? $workspaceUnreadCount : '' }}</span>
                    </a>
                    <span class="topbar-divider" aria-hidden="true"></span>
                    <div class="account-menu" @keydown.escape.window="accountMenuOpen = false">
                        <button class="account-trigger" type="button" aria-haspopup="menu"
                            :aria-expanded="String(accountMenuOpen)" @click="accountMenuOpen = !accountMenuOpen">
                            <span class="topbar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="topbar-user-copy">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->role === 'professor' ? 'Professor' : 'Student' }}</span>
                            </span>
                            <x-ui-icon name="chevron-down" class="icon account-chevron" />
                        </button>
                        <div class="account-dropdown" role="menu" x-show="accountMenuOpen" x-cloak
                            @click.outside="accountMenuOpen = false">
                            <div class="account-dropdown-profile">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                                <span class="role-badge">{{ auth()->user()->role === 'professor' ? 'Professor' : 'Student' }}</span>
                            </div>
                            <a href="{{ route('settings.edit') }}" role="menuitem">
                                <x-ui-icon name="settings" class="icon" /> Account settings
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="account-signout" type="submit" role="menuitem">
                                    <x-ui-icon name="logout" class="icon" /> Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            <div class="live-notification" role="status" aria-live="polite" x-show="liveNotice"
                x-text="liveNotice" x-cloak></div>
            <main id="main" class="student-main">
                <x-notices />
                @isset($header){{ $header }}@endisset
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
