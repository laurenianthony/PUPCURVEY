<x-guest-layout>
    <x-slot:title>Verify your email</x-slot:title>
    <x-slot:intro>Open the verification link in your inbox to confirm your email address.</x-slot:intro>
    <form class="account-form" method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn account-submit" type="submit">Resend verification email</button>
    </form>
    <form class="account-switch" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="account-link" type="submit">Log out</button>
    </form>
</x-guest-layout>
