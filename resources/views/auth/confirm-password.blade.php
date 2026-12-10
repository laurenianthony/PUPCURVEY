<x-guest-layout>
    <x-slot:title>Confirm password</x-slot:title>
    <x-slot:intro>Enter your current password to continue.</x-slot:intro>
    <form class="account-form" method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <label class="field" for="password">Current password
            <x-password-input id="password" name="password" autocomplete="current-password" required autofocus />
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <button type="submit" class="btn account-submit">Confirm password</button>
    </form>
</x-guest-layout>