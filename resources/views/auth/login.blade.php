<x-guest-layout>
    <x-slot:title>Welcome back</x-slot:title>
    <x-slot:intro>Log in to your PUPulse account.</x-slot:intro>

    <form class="account-form" method="POST" action="{{ route('login') }}">
        @csrf
        <label class="field" for="email">Email address
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </label>
        <label class="field" for="password">Password
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </label>
        <div class="account-options">
            <label class="account-check"><input type="checkbox" name="remember" @checked(old('remember'))> Remember me</label>
            <a class="account-link" href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button type="submit" class="btn account-submit">Log in</button>
    </form>
    <p class="account-switch">New to PUPulse? <a class="account-link" href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>
