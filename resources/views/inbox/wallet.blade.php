<x-app-layout>
    <x-slot:title>Wallet</x-slot:title>
    <header class="page-head">
        <div>
            <h1>Wallet</h1>
            <p class="lead">Your points are earned by completing surveys and can be redeemed with a professor.</p>
        </div>
    </header>
    <div class="stack">
        <section class="panel inbox-balance" aria-labelledby="balance-heading">
            <h2 id="balance-heading">Available balance</h2>
            <p><strong>{{ number_format($user->wallet_balance) }}</strong> {{ $user->wallet_balance === 1 ? 'point' : 'points' }}</p>
        </section>
        <section class="panel stack">
            <div class="section-heading">
                <span class="section-icon"><x-ui-icon name="wallet" class="icon" /></span>
                <div><h2>Redeem points</h2><p class="muted">Choose a professor and the number of points to redeem.</p></div>
            </div>
            @if ($user->status === 'restricted')
                <p class="muted">Point redemption is restricted for your account.</p>
            @elseif ($user->wallet_balance < 1)
                <p class="muted">Complete a survey to earn your first point.</p>
                <div><a class="inbox-link" href="{{ route('surveys.index') }}">Browse surveys</a></div>
            @elseif ($professors->isEmpty())
                <p class="muted">There are no professors accepting redemptions right now.</p>
            @else
                <form method="POST" action="{{ route('wallet.redeem') }}" class="stack">
                    @csrf
                    <div class="fields">
                        <label class="field">
                            Professor
                            <select name="professor_id" required>
                                <option value="">Choose a professor</option>
                                @foreach ($professors as $professor)
                                    <option value="{{ $professor->id }}" @selected((string) old('professor_id') === (string) $professor->id)>{{ $professor->name }}</option>
                                @endforeach
                            </select>
                            @error('professor_id')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                        <label class="field">
                            Points to redeem
                            <input type="number" name="points" inputmode="numeric" pattern="[0-9]*" min="1" max="{{ max(1, (int) $user->wallet_balance) }}" step="1" value="{{ (int) old('points', 1) }}" required>
                            @error('points')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <div><button class="btn" type="submit">Redeem points</button></div>
                </form>
            @endif
        </section>
        <section class="panel stack">
            <div class="section-heading">
                <span class="section-icon"><x-ui-icon name="inbox" class="icon" /></span>
                <div><h2>Transaction history</h2><p class="muted">A clear record of points earned and redeemed.</p></div>
            </div>
            @if ($transactions->isEmpty())
                <p class="muted">Your earnings and redemptions will appear here.</p>
            @else
                <ul class="inbox-list">
                    @foreach ($transactions as $transaction)
                        <li class="inbox-split">
                            <div>
                                @if ($transaction->type === 'prof_redemption')
                                    <strong>Point redemption</strong>
                                    <p class="meta">Redeemed with {{ $transaction->professor?->name ?? 'Professor no longer listed' }} · {{ $transaction->created_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</p>
                                @else
                                    <strong>{{ $transaction->description ?: str($transaction->type)->headline() }}</strong>
                                    <p class="meta">{{ str($transaction->type)->headline() }} · {{ $transaction->created_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</p>
                                @endif
                            </div>
                            <span class="pill inbox-amount">{{ $transaction->amount > 0 ? '+' : '' }}{{ $transaction->amount }} {{ abs($transaction->amount) === 1 ? 'pt' : 'pts' }}</span>
                        </li>
                    @endforeach
                </ul>
                {{ $transactions->links() }}
            @endif
        </section>
    </div>
</x-app-layout>
