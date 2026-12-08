<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Professor Redemptions</h2>
            <span class="text-sm text-gray-600">{{ $professor->name }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @forelse ($transactions as $transaction)
                <article class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-gray-200">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $transaction->user?->name ?? 'Student account' }}</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Student ID: {{ $transaction->user?->student_id ?? 'N/A' }}
                                · {{ $transaction->user?->program ?? 'N/A' }}
                                · Year {{ $transaction->user?->year_level ?? 'N/A' }}
                            </p>
                            <p class="mt-2 text-sm text-gray-700">{{ $transaction->description }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $transaction->created_at?->format('M d, Y h:i A') }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-amber-700">{{ abs($transaction->amount) }} points</span>
                            @if ($transaction->verified_at)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                    Verified {{ $transaction->verified_at->format('M d, Y h:i A') }}
                                </span>
                            @else
                                <form method="POST" action="{{ route('professor.redemptions.verify', $transaction) }}">
                                    @csrf
                                    <x-primary-button>{{ __('Verify redemption') }}</x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-lg bg-white p-8 text-center text-gray-600 shadow-sm ring-1 ring-gray-200">
                    No redemptions have been assigned to your account yet.
                </div>
            @endforelse

            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>
