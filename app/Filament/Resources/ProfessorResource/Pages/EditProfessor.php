<?php

namespace App\Filament\Resources\ProfessorResource\Pages;

use App\Filament\Resources\ProfessorResource;
use Filament\Resources\Pages\EditRecord;

class EditProfessor extends EditRecord
{
    // Bind this page to the ProfessorResource class.
    protected static string $resource = ProfessorResource::class;

    // Remove header actions to prevent deleting the record from the edit page.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
