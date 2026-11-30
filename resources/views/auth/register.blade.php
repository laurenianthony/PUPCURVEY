<x-guest-layout>
    <x-slot:title>Create your account</x-slot:title>
    <x-slot:brandPanel>
        <x-brand />
        <p>Answer campus surveys, earn points, and gather responses for your own research at PUP Calauan.</p>
    </x-slot:brandPanel>

    <form class="account-form" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="account-field-pair">
            <label class="field" for="name">Full name
                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
            </label>
            <label class="field" for="student_id">Student ID
                <input id="student_id" name="student_id" value="{{ old('student_id') }}" pattern="[0-9]{4}-[0-9]{5}-CL-[0-9]" placeholder="2024-00123-CL-0" title="Use the format 2024-00123-CL-0" required>
            </label>
        </div>
        <label class="field" for="email">Email address
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autocapitalize="none" maxlength="255" required>
        </label>
        <div class="account-field-pair">
            <label class="field" for="program">Program
                <select id="program" name="program" required>
                    <option value="">Select program</option>
                    @foreach (['BSIT', 'BTLED', 'BSENT'] as $program)
                        <option value="{{ $program }}" @selected(old('program') === $program)>{{ $program }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field" for="year_level">Year level
                <select id="year_level" name="year_level" required>
                    <option value="">Select year</option>
                    @foreach ([1 => '1st year', 2 => '2nd year', 3 => '3rd year', 4 => '4th year'] as $level => $label)
                        <option value="{{ $level }}" @selected((string) old('year_level') === (string) $level)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="account-field-pair">
            <label class="field" for="password">Password
                <input id="password" name="password" type="password" autocomplete="new-password" required>
            </label>
            <label class="field" for="password_confirmation">Confirm password
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </label>
        </div>
        <button type="submit" class="btn account-submit">Create account</button>
    </form>
    <p class="account-switch">Already registered? <a class="account-link" href="{{ route('login') }}">Log in</a></p>
</x-guest-layout>
