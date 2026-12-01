<x-guest-layout>
    <x-slot:title>Welcome to PUPulse</x-slot:title>
    <x-slot:intro>Log in to your PUPulse account.</x-slot:intro>

    @php // Ask browsers not to restore saved credentials into this form. @endphp
    <form class="account-form" method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf
        <label class="field" for="email">Email address
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="off" required autofocus>
        </label>
        <label class="field" for="password">Password
            <x-password-input id="password" name="password" autocomplete="new-password" required />
        </label>
        <div class="account-options">
            <label class="account-check"><input type="checkbox" name="remember" @checked(old('remember'))> Remember me</label>
            <a class="account-link" href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button type="submit" class="btn account-submit">Log in</button>
    </form>
    <p class="account-switch">New to PUPulse? <a class="account-link" href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>
