<x-app-layout>
    <x-slot:title>Survey feed</x-slot:title>
    <header class="page-head">
        <div>
            <p class="eyebrow">Professor workspace</p>
            <h1>Survey feed</h1>
            <p class="lead">Browse published campus surveys. Professor accounts can view details but cannot submit responses.</p>
        </div>
        <span class="role-badge role-badge-heading">Professor</span>
    </header>

    <div class="feed-list">
        @forelse ($surveys as $survey)
            <x-survey-feed-card :survey="$survey" :href="route('professor.surveys.show', $survey)" :show-reward="false" />
        @empty
            <section class="panel empty-state">
                <span class="empty-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <h2>No published surveys yet</h2>
                <p class="muted">Published surveys will appear here when they are approved.</p>
            </section>
        @endforelse
    </div>
    {{ $surveys->links() }}
</x-app-layout>
