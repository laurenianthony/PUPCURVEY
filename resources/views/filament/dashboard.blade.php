<x-filament-panels::page>
    <section class="campus-review" aria-labelledby="verification-heading">
        <div>
            <h2 id="verification-heading">Student verification</h2>
            <p>Review student IDs and approve access to campus surveys.</p>
        </div>
        <a href="{{ \App\Filament\Resources\PendingUserResource::getUrl() }}">Review registrations</a>
    </section>
    <x-filament-widgets::widgets :columns="$this->getColumns()" :widgets="$this->getVisibleWidgets()" />
    <section class="campus-tools" aria-label="Administration tools">
        @foreach ([
            [\App\Filament\Resources\SurveyReviewResource::class, 'Survey moderation', 'Preview surveys and review publication requests.'],
            [\App\Filament\Resources\UserResource::class, 'User management', 'Manage accounts, restrictions, and point adjustments.'],
            [\App\Filament\Resources\ProfessorResource::class, 'Professor directory', 'Manage the professors available for redemption.'],
            [\App\Filament\Resources\WalletTransactionResource::class, 'Wallet ledger', 'Inspect student rewards and redemption history.'],
        ] as [$resource, $label, $description])
            @if ($resource::canViewAny())
                <a href="{{ $resource::getUrl() }}"><strong>{{ $label }}</strong><span>{{ $description }}</span></a>
            @endif
        @endforeach
    </section>
</x-filament-panels::page>
