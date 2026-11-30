<x-guest-layout>
    <x-slot:title>Student surveys at PUP Calauan</x-slot:title>
    <x-slot:intro>Find surveys for your program, earn points for answering, and gather responses for your own research.</x-slot:intro>
    <div class="account-home-actions">
        @auth
            <a class="btn account-submit" href="{{ route('dashboard') }}">Open dashboard</a>
        @else
            <a class="btn account-submit" href="{{ route('login') }}">Dive in to the portal</a>
        @endauth
    </div>
</x-guest-layout>
