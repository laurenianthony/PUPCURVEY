<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletTransactionResource\Pages\ListWalletTransactions;
use App\Models\WalletTransaction;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class WalletTransactionResource extends Resource
{
    // Bind this resource to the WalletTransaction model.
    protected static ?string $model = WalletTransaction::class;

    // Set the icon shown in the admin sidebar.
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    // Set the label displayed in the admin sidebar.
    protected static ?string $navigationLabel = 'Wallet Ledger';

    // Group this resource under Wallet & Rewards in the sidebar.
    protected static ?string $navigationGroup = 'Wallet & Rewards';

    // Sort order within the navigation group.
    protected static ?int $navigationSort = 2;

    // Disable the form schema since this resource is strictly read-only.
    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->label('Date'),
                TextColumn::make('user.student_id')
                    ->label('Student ID')
                    ->searchable()
                    ->placeholder('N/A'),
                TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable(),
                // Display transaction types with distinct color badges.
                TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'success' => 'survey_answer',
                        'warning' => 'prof_redemption',
                        'info' => 'admin_adjustment',
                    ]),
                TextColumn::make('professor.name')
                    ->label('Professor')
                    ->searchable()
                    ->placeholder('—'),
                // Format amounts with a sign prefix and color-code positive or negative values.
                TextColumn::make('amount')
                    ->sortable()
                    ->formatStateUsing(fn($state): string => (int) $state > 0 ? '+' . $state : (string) $state)
                    ->color(fn($state): string => (int) $state > 0 ? 'success' : 'danger'),
                TextColumn::make('description')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('type')->options([
                    'survey_answer' => 'Survey Answer',
                    'prof_redemption' => 'Professor Redemption',
                    'admin_adjustment' => 'Admin Adjustment',
                ]),
                SelectFilter::make('professor_id')
                    ->relationship('professor', 'name')
                    ->label('Professor'),
            ]);
    }

    // Eager-load related models to optimize database queries.
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'professor'])
            ->latest();
    }

    // Disable record creation since this ledger is system-generated only.
    public static function canCreate(): bool
    {
        return false;
    }

    // Disable editing to maintain ledger integrity.
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    // Disable deleting to maintain audit trail history.
    public static function canDelete(Model $record): bool
    {
        return false;
    }

    // Register the only page available for this resource.
    public static function getPages(): array
    {
        return [
            'index' => ListWalletTransactions::route('/'),
        ];
    }
}
