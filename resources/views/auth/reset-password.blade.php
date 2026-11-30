<x-guest-layout>
    <x-slot:title>Reset password</x-slot:title>
    <x-slot:intro>Choose a new password for your account.</x-slot:intro>
    <form class="account-form" method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <label class="field" for="email">Email address
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" autocomplete="username" required autofocus>
        </label>
        <label class="field" for="password">New password
            <input id="password" name="password" type="password" autocomplete="new-password" required>
        </label>
        <label class="field" for="password_confirmation">Confirm new password
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </label>
        <button type="submit" class="btn account-submit">Reset password</button>
    </form>
</x-guest-layout>
