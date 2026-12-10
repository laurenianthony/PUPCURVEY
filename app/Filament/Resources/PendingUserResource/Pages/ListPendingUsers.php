<?php

namespace App\Filament\Resources\PendingUserResource\Pages;

use App\Filament\Resources\PendingUserResource;
use Filament\Resources\Pages\ListRecords;

class ListPendingUsers extends ListRecords
{
    // Bind this page to the PendingUserResource class.
    protected static string $resource = PendingUserResource::class;

    // Override default header actions to hide the create button on this specific page.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
