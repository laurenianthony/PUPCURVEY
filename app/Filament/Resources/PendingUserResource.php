<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PendingUserResource\Pages\ListPendingUsers;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Notification;

class PendingUserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Pending Verifications';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 1;

    // Disable the form schema since this resource is only used for viewing and processing lists.
    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_id')
                    ->label('Student ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('program')
                    ->badge()
                    ->sortable(),
                TextColumn::make('year_level')
                    ->label('Year')
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->label('Registered'),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Approve registration')
                    ->color('success')
                    ->requiresConfirmation()
                    // Change the user's status to active to grant system access.
                    ->action(function (User $record): void {
                        $record->update(['status' => 'active']);

                        Notification::make()
                            ->title('User approved')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->iconButton()
                    ->tooltip('Reject registration')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Reject and permanently delete this unverified registration?')
                    // Delete the user record from the database to reject the registration.
                    ->action(function (User $record): void {
                        $record->delete();

                        Notification::make()
                            ->title('Registration rejected')
                            ->warning()
                            ->send();
                    }),
            ]);
    }

    // Filter the base query to only retrieve users with a pending status.
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', 'pending')
            ->whereIn('role', ['user', 'student']);
    }

    // Disable the create action for this resource.
    public static function canCreate(): bool
    {
        return false;
    }

    // Display the total count of pending users as a badge in the sidebar.
    public static function getNavigationBadge(): ?string
    {
        $pendingCount = User::where('status', 'pending')->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPendingUsers::route('/'),
        ];
    }
}
