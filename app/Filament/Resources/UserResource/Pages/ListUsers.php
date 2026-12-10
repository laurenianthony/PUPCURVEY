<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    // Bind this page to the UserResource class.
    protected static string $resource = UserResource::class;

    // Remove the "Create" button because users register themselves through the public site.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
