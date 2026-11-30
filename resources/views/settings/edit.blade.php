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
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required
                           @error('current_password', 'updatePassword') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                    @error('current_password', 'updatePassword')
                        <p class="inbox-error" id="current-password-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="fields">
                    <div class="field">
                        <label for="password">New password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password" required
                               @error('password', 'updatePassword') aria-invalid="true" aria-describedby="new-password-error" @enderror>
                        @error('password', 'updatePassword')
                            <p class="inbox-error" id="new-password-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <label class="field">
                        Confirm new password
                        <input type="password" name="password_confirmation" autocomplete="new-password" required>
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
