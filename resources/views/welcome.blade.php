<x-guest-layout>
    <x-slot:title>Discover. Participate. Contribute.</x-slot:title>
    <x-slot:intro>Join research surveys within the PUP Calauan community and make every response count.</x-slot:intro>
    <div class="account-home-actions">
        @auth
            <a class="btn account-submit" href="{{ route('dashboard') }}">Open dashboard</a>
        @else
            @php // Keep the main action clear for visitors. @endphp
            <a class="btn account-submit" href="{{ route('login') }}">Join PUPulse</a>
        @endauth
    </div>
</x-guest-layout>
