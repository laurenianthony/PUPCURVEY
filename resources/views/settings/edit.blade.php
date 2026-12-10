<x-app-layout>
    <x-slot:title>Account settings</x-slot:title>
    <header class="page-head">
        <div>
            <h1>Account settings</h1>
            <p class="lead">Manage your profile details and account security.</p>
        </div>
    </header>
    <div class="stack">
        <section class="panel settings-profile">
            <span class="settings-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div>
                <h2>{{ $user->name }}</h2>
                <p class="muted">{{ $user->email }}</p>
                <p class="meta">
                    @if ($user->role === 'professor')
                        Professor account
                    @else
                        {{ $user->program ?: 'Student account' }}@if ($user->year_level) · Year {{ $user->year_level }}@endif
                    @endif
                </p>
            </div>
        </section>
        <section class="panel stack">
            <div class="section-heading">
                <span class="section-icon"><x-ui-icon name="settings" class="icon" /></span>
                <div><h2>Change password</h2><p class="muted">For security, enter your current password before choosing a new one.</p></div>
            </div>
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
            <h2>Password recovery</h2>
            <p class="muted">Send a password reset link to <strong>{{ $user->email }}</strong>.</p>
            <form method="POST" action="{{ route('settings.send-reset-link') }}">
                @csrf
                <button class="btn secondary" type="submit">Email me a reset link</button>
            </form>
        </section>
    </div>
</x-app-layout>
