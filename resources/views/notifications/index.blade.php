<x-app-layout>
    <x-slot:title>Notifications</x-slot:title>

    <header class="page-head">
        <div>
            <h1>Notifications</h1>
            <p class="lead">Updates about points and your surveys.</p>
        </div>
        @if (auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="btn secondary" type="submit">Mark all as read</button>
            </form>
        @endif
    </header>

    <div class="stack">
        @forelse ($notifications as $notification)
            <article class="panel stack" @if (! $notification->read_at) aria-label="Unread notification" @endif>
                <div class="inbox-split">
                    <h2>{{ $notification->data['title'] ?? 'Notification' }}</h2>
                    @unless ($notification->read_at)
                        <span class="pill">New</span>
                    @endunless
                </div>
                <p>{{ $notification->data['message'] ?? '' }}</p>
                <p class="meta">{{ $notification->created_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</p>
                <div class="row">
                    @if (filled($notification->data['url'] ?? null))
                        <a class="btn secondary" href="{{ $notification->data['url'] }}">Open</a>
                    @endif
                    @unless ($notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button class="inbox-link" type="submit">Mark as read</button>
                        </form>
                    @endunless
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
