<x-filament-panels::page>
    {{-- Render the visible dashboard widgets in a responsive grid. --}}
    <x-filament-widgets::widgets :columns="$this->getColumns()" :widgets="$this->getVisibleWidgets()" />

    {{-- Quick access links to primary administration tools. --}}
    <section class="campus-tools" aria-label="Administration tools">
        {{-- Loop through each resource and display it only if the user has permission to view it. --}}
        @foreach ([
        [\App\Filament\Resources\SurveyReviewResource::class, 'Survey moderation', 'Preview surveys and review publication requests.', 'survey'],
        [\App\Filament\Resources\UserResource::class, 'User management', 'Manage accounts, restrictions, and point adjustments.', 'users'],
        [\App\Filament\Resources\ProfessorResource::class, 'Professor directory', 'Manage the professors available for redemption.', 'graduation-cap'],
        [\App\Filament\Resources\WalletTransactionResource::class, 'Wallet ledger', 'Inspect student rewards and redemption history.', 'wallet'],
        ] as [$resource, $label, $description, $icon])
        @if ($resource::canViewAny())
        <a href="{{ $resource::getUrl() }}">
            {{-- Icon for the administration tool. --}}
            <span class="campus-tool-icon"><x-ui-icon :name="$icon" class="icon" /></span>
            {{-- Title and description for the administration tool. --}}
            <span class="campus-tool-copy"><strong>{{ $label }}</strong><span>{{ $description }}</span></span>
        </a>
        @endif
        @endforeach
    </section>
</x-filament-panels::page>