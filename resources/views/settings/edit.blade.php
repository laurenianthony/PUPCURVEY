<x-app-layout>
    <x-slot:title>Account settings</x-slot:title>
    <header class="page-head">
        <div>
            <h1>Account settings</h1>
            <p class="lead">{{ $user->name }} · {{ $user->program }} · Year {{ $user->year_level }}</p>
        </div>
    </header>
    <div class="stack">
        <section class="panel stack">
            <h2>Change password</h2>
            <form method="POST" action="{{ route('password.update') }}" class="stack">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="current_password">Current password</label>
                    <x-password-input id="current_password" name="current_password" autocomplete="current-password" required
                        :aria-invalid="$errors->updatePassword->has('current_password') ? 'true' : null"
                        :aria-describedby="$errors->updatePassword->has('current_password') ? 'current-password-error' : null" />
                    @error('current_password', 'updatePassword')
                        <p class="inbox-error" id="current-password-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="fields">
                    <div class="field">
                        <label for="password">New password</label>
                        <x-password-input id="password" name="password" autocomplete="new-password" required
                            :aria-invalid="$errors->updatePassword->has('password') ? 'true' : null"
                            :aria-describedby="$errors->updatePassword->has('password') ? 'new-password-error' : null" />
                        @error('password', 'updatePassword')
                            <p class="inbox-error" id="new-password-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <label class="field">
                        Confirm new password
                        <x-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" required />
                    </label>
                </div>
                <div><button class="btn" type="submit">Save password</button></div>
            </form>
        </section>
        <section class="panel stack">
            <h2>Email a reset link</h2>
            <p class="muted">Send a password reset link to <strong>{{ $user->email }}</strong>.</p>
            <form method="POST" action="{{ route('settings.send-reset-link') }}">
                @csrf
                <button class="btn secondary" type="submit">Send reset link</button>
            </form>
        </section>
    </div>
</x-app-layout>
