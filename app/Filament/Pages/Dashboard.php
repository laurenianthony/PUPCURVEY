<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    // Set the main heading displayed at the top of the dashboard page.
    protected static ?string $title = 'Campus administration';

    // Set the label shown in the admin sidebar navigation menu.
    protected static ?string $navigationLabel = 'Overview';

    // Define a custom Blade view to override the default dashboard layout.
    protected static string $view = 'filament.dashboard';

    // Register the widgets that should appear on this dashboard.
    public function getWidgets(): array
    {
        return [StatsOverview::class];
    }
}
