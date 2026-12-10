<x-guest-layout>
    <x-slot:title>Forgot password?</x-slot:title>
    <x-slot:intro>Enter your account email to receive a password reset link.</x-slot:intro>
    <form class="account-form" method="POST" action="{{ route('password.email') }}">
        @csrf
        <label class="field" for="email">Email address
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <button type="submit" class="btn account-submit">Email reset link</button>
    </form>
    <p class="account-switch"><a class="account-link" href="{{ route('login') }}">Back to login</a></p>
</x-guest-layout>