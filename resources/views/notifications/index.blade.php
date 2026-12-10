<x-app-layout>
    <x-slot:title>Notifications</x-slot:title>

    <header class="page-head">
        <div>
            <h1>Notifications</h1>
            <p class="lead">A record of updates about your surveys and points.</p>
        </div>
        @if ($unreadNotificationsCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="btn secondary" type="submit">Mark all as read</button>
            </form>
        @endif
    </header>

    <div class="stack">
        @forelse ($notifications as $notification)
            @php
                $type = $notification->data['type'] ?? 'update';
                $icon = match ($type) {
                    'points_earned' => 'survey',
                    'points_redeemed' => 'wallet',
                    'survey_status' => 'inbox',
                    default => 'bell',
                };
            @endphp
            <article class="panel notification-card {{ $notification->read_at ? '' : 'is-unread' }}">
                <span class="notification-icon" data-type="{{ $type }}">
                    <x-ui-icon :name="$icon" class="icon" />
                </span>
                <div class="notification-content">
                    <div class="notification-heading">
                        <div>
                            <span class="notification-kind">{{ str($type)->replace('_', ' ')->headline() }}</span>
                            <h2>{{ $notification->data['title'] ?? 'Notification' }}</h2>
                        </div>
                        @unless ($notification->read_at)
                            <span class="notification-new">New</span>
                        @endunless
                    </div>
                    <p>{{ $notification->data['message'] ?? '' }}</p>
                    <time class="meta" datetime="{{ $notification->created_at->toIso8601String() }}"
                        title="{{ $notification->created_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT">
                        {{ $notification->created_at->diffForHumans() }}
                    </time>
                    <div class="notification-actions">
                        @if (filled($notification->data['url'] ?? null))
                            <a class="btn secondary" href="{{ $notification->data['url'] }}">View details <x-ui-icon name="external" class="icon" /></a>
                        @endif
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button class="icon-button" type="submit" title="Mark as read" aria-label="Mark '{{ $notification->data['title'] ?? 'notification' }}' as read">
                                    <x-ui-icon name="check" class="icon" />
                                </button>
                            </form>
                        @endunless
                    </div>
                </div>
            </article>
        @empty
            <section class="panel empty-state">
                <h2>You’re all caught up</h2>
                <p class="muted">New updates will appear here.</p>
            </section>
        @endforelse
    </div>

    {{ $notifications->links() }}
</x-app-layout>
