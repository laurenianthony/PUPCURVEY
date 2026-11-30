<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Campus administration';

    protected static ?string $navigationLabel = 'Overview';

    protected static string $view = 'filament.dashboard';
}
