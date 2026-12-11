<x-app-layout>
    <x-slot:title>Professor dashboard</x-slot:title>
    <header class="page-head">
        <div>
            <p class="eyebrow">Professor workspace</p>
            <h1>Redemption requests</h1>
            <p class="lead">Review points students have redeemed with you and mark them verified.</p>
        </div>
        <span class="role-badge role-badge-heading">Professor</span>
    </header>

    <section class="workspace-metrics professor-metrics" aria-label="Your dashboard metrics">
        <a class="workspace-metric" href="{{ route('professor.dashboard', ['redemption_status' => 'pending']) }}#redemptions">
            <span class="workspace-metric-icon"><x-ui-icon name="clock" class="icon" /></span>
            <div><p>Needs verification</p><strong>{{ number_format($pendingRedemptionsCount) }}</strong></div>
        </a>
        <a class="workspace-metric" href="{{ route('professor.dashboard', ['redemption_status' => 'verified']) }}#redemptions">
            <span class="workspace-metric-icon"><x-ui-icon name="check" class="icon" /></span>
            <div><p>Verified redemptions</p><strong>{{ number_format($verifiedRedemptionsCount) }}</strong></div>
        </a>
        <a class="workspace-metric" href="{{ route('professor.dashboard') }}#redemptions">
            <span class="workspace-metric-icon"><x-ui-icon name="wallet" class="icon" /></span>
            <div><p>Points redeemed with you</p><strong>{{ number_format($pointsRedeemed) }}</strong></div>
        </a>
        <a class="workspace-metric" href="{{ route('professor.surveys.index') }}">
            <span class="workspace-metric-icon"><x-ui-icon name="survey" class="icon" /></span>
            <div><p>Published surveys</p><strong>{{ number_format($publishedSurveysCount) }}</strong></div>
        </a>
    </section>

    @if ($redemptionStatus)
        <p class="notice" role="status">
            Showing {{ $redemptionStatus }} redemptions.
            <a href="{{ route('professor.dashboard') }}#redemptions">Show all redemptions</a>
        </p>
    @endif

    <div class="redemption-list" id="redemptions">
        @forelse ($redemptions as $transaction)
            <article class="panel redemption-card">
                <div class="redemption-student">
                    <span class="student-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($transaction->user?->name ?? 'S', 0, 1)) }}</span>
                    <div>
                        <h2>{{ $transaction->user?->name ?? 'Student account' }}</h2>
                        <p class="meta">
                            {{ $transaction->user?->student_id ?? 'Student ID unavailable' }}
                            <span aria-hidden="true">·</span> {{ $transaction->user?->program ?? 'Program unavailable' }}
                            @if ($transaction->user?->year_level)<span aria-hidden="true">·</span> Year {{ $transaction->user?->year_level }}@endif
                        </p>
                    </div>
                </div>
                <div class="redemption-detail">
                    <span class="redemption-points">{{ number_format(abs($transaction->amount)) }} <small>{{ \Illuminate\Support\Str::plural('pt', abs((int) $transaction->amount)) }}</small></span>
                    <span class="meta">{{ $transaction->created_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</span>
                </div>
                <div class="redemption-status">
                    @if ($transaction->verified_at)
                        <span class="status-badge status-verified"><x-ui-icon name="check" class="icon" /> Verified</span>
                        <time class="meta" datetime="{{ $transaction->verified_at->toIso8601String() }}">
                            {{ $transaction->verified_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT
                        </time>
                    @else
                        <span class="status-badge status-pending">Needs verification</span>
                        <form method="POST" action="{{ route('professor.redemptions.verify', $transaction) }}">
                            @csrf
                            <button class="icon-button icon-button-primary" type="submit" title="Verify redemption"
                                aria-label="Verify redemption for {{ $transaction->user?->name ?? 'student' }} ({{ abs($transaction->amount) }} {{ \Illuminate\Support\Str::plural('pt', abs((int) $transaction->amount)) }})">
                                <x-ui-icon name="check" class="icon" />
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <section class="panel empty-state">
                <span class="empty-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <h2>No redemptions yet</h2>
                <p class="muted">When students redeem points with you, requests will appear here.</p>
            </section>
        @endforelse
    </div>
    {{ $redemptions->links() }}
</x-app-layout>
