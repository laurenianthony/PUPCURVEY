<x-guest-layout>
    <x-slot:title>Verification pending</x-slot:title>
    <x-slot:intro>Your account is pending review. An administrator must verify your student ID before you can access surveys.</x-slot:intro>
    <dl class="account-details">
        <div>
            <dt>Full name</dt>
            <dd>{{ auth()->user()->name }}</dd>
        </div>
        <div>
            <dt>Student ID</dt>
            <dd>{{ auth()->user()->student_id }}</dd>
        </div>
        <div>
            <dt>Program and year</dt>
            <dd>{{ auth()->user()->program }} · Year {{ auth()->user()->year_level }}</dd>
        </div>
    </dl>
    <a class="btn account-submit" href="{{ route('verification.pending', ['check' => 1]) }}">Check account status</a>
    @if ($checked)
    <dialog open class="verification-dialog" aria-labelledby="verification-result"
        x-data x-init="$el.close(); $el.showModal()" @close="document.querySelector('.account-submit').focus()">
        <h2 id="verification-result">Still awaiting approval</h2>
        <p>Your student ID is still being reviewed. Please check back later.</p>
        <form method="dialog"><button type="submit" class="btn account-submit" autofocus>Got it</button></form>
    </dialog>
    @endif
    <form class="account-switch" method="POST" action="{{ route('logout') }}">
        @csrf
        @php // Keep logout feedback clear on the pending account screen. @endphp
        <button class="account-link logout-button" type="submit">Log out</button>
    </form>
</x-guest-layout>