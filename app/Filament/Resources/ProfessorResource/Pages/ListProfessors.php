<?php

namespace App\Filament\Resources\ProfessorResource\Pages;

use App\Filament\Resources\ProfessorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfessors extends ListRecords
{
    // Bind this page to the ProfessorResource class.
    protected static string $resource = ProfessorResource::class;

    // Add a header action to allow creating new professor records from this list.
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
