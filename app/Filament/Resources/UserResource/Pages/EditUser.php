<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    // Bind this page to the UserResource class.
    protected static string $resource = UserResource::class;

    // Remove default header actions to prevent deleting the user directly from the edit page.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
