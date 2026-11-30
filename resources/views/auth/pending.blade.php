<x-guest-layout>
    <x-slot:title>Verification pending</x-slot:title>
    <x-slot:intro>Your registration is waiting for student ID verification by a campus administrator.</x-slot:intro>
    <dl class="account-details">
        <div><dt>Full name</dt><dd>{{ auth()->user()->name }}</dd></div>
        <div><dt>Student ID</dt><dd>{{ auth()->user()->student_id }}</dd></div>
        <div><dt>Program and year</dt><dd>{{ auth()->user()->program }} · Year {{ auth()->user()->year_level }}</dd></div>
    </dl>
    <a class="btn account-submit" href="{{ route('verification.pending', ['check' => 1]) }}">Check account status</a>
    @if ($checked)
        <dialog open class="verification-dialog" aria-labelledby="verification-result"
            x-data x-init="$el.close(); $el.showModal()" @close="document.querySelector('.account-submit').focus()">
            <h2 id="verification-result">Still awaiting approval</h2>
            <p>A campus administrator has yet to approve your student ID. You can check here again after verification.</p>
            <form method="dialog"><button type="submit" class="btn account-submit" autofocus>Got it</button></form>
        </dialog>
    @endif
    <form class="account-switch" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="account-link" type="submit">Log out</button>
    </form>
</x-guest-layout>
