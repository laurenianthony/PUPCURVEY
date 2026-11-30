<x-app-layout>
    <x-slot:title>Wallet</x-slot:title>
    <header class="page-head">
        <div>
            <h1>Wallet</h1>
            <p class="lead">Earn one point for every survey you complete.</p>
        </div>
    </header>
    <div class="stack">
        <section class="panel inbox-balance" aria-labelledby="balance-heading">
            <h2 id="balance-heading">Available balance</h2>
            <p><strong>{{ number_format($user->wallet_balance) }}</strong> {{ $user->wallet_balance === 1 ? 'point' : 'points' }}</p>
        </section>
        <section class="panel stack">
            <h2>Redeem points</h2>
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
                        </label>
                        <label class="field">
                            Points to redeem
                            <input type="number" name="points" inputmode="numeric" min="1" max="{{ $user->wallet_balance }}" step="1" value="{{ old('points', 1) }}" required>
                        </label>
                    </div>
                    <div><button class="btn" type="submit">Redeem points</button></div>
                </form>
            @endif
        </section>
        <section class="panel stack">
            <h2>Transaction history</h2>
            @if ($transactions->isEmpty())
                <p class="muted">Your earnings and redemptions will appear here.</p>
            @else
                <ul class="inbox-list">
                    @foreach ($transactions as $transaction)
                        <li class="inbox-split">
                            <div>
                                <strong>{{ $transaction->description ?: str($transaction->type)->headline() }}</strong>
                                <p class="meta">{{ str($transaction->type === 'prof_redemption' ? 'professor_redemption' : $transaction->type)->headline() }} · {{ $transaction->created_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</p>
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
