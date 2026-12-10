<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfessorResource\Pages\CreateProfessor;
use App\Filament\Resources\ProfessorResource\Pages\EditProfessor;
use App\Filament\Resources\ProfessorResource\Pages\ListProfessors;
use App\Models\Professor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class ProfessorResource extends Resource
{
    // Bind this resource to the Professor model.
    protected static ?string $model = Professor::class;

    // Set the icon shown in the admin sidebar.
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    // Set the label displayed in the admin sidebar.
    protected static ?string $navigationLabel = 'Professors';

    // Group this resource under Wallet & Rewards in the sidebar.
    protected static ?string $navigationGroup = 'Wallet & Rewards';

    // Sort order within the navigation group.
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            // Section for generating the professor's system login credentials.
            Section::make('Professor login')
                ->description('Create sign-in details for the professor dashboard.')
                ->schema([
                    TextInput::make('account_email')
                        ->label('Email address')
                        ->email()
                        ->required(fn(string $operation): bool => $operation === 'create')
                        ->rules(['unique:users,email'])
                        ->maxLength(255),
                    TextInput::make('account_password')
                        ->label('Initial password')
                        ->password()
                        ->revealable()
                        ->required(fn(string $operation): bool => $operation === 'create')
                        ->confirmed()
                        ->minLength(12)
                        ->helperText('Set an initial password and share it with the professor securely.'),
                    TextInput::make('account_password_confirmation')
                        ->label('Confirm initial password')
                        ->password()
                        ->revealable()
                        ->required(fn(Get $get, string $operation): bool => $operation === 'create' && filled($get('account_password'))),
                ])
                // Only display these credential fields during record creation.
                ->visibleOn('create'),
            Toggle::make('is_active')
                ->label('Active for Redemption')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
                TextColumn::make('wallet_transactions_count')
                    ->counts('walletTransactions')
                    ->label('Total Redemptions'),
            ])
            ->actions([
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit professor'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete professor')
                    ->using(function (Professor $record): void {
                        // Use a transaction to ensure the user account and professor record are deleted together.
                        DB::transaction(function () use ($record): void {
                            if ($record->user) {
                                $record->user->notifications()->delete();
                                $record->user->delete();
                            }

                            $record->delete();
                        });
                    })
                    // Only allow deletion if the professor has zero wallet transactions to preserve ledger history.
                    ->visible(fn(Professor $record): bool => $record->walletTransactions()->count() === 0),
            ]);
    }

    // Register the pages available for this resource.
    public static function getPages(): array
    {
        return [
            'index' => ListProfessors::route('/'),
            'create' => CreateProfessor::route('/create'),
            'edit' => EditProfessor::route('/{record}/edit'),
        ];
    }
}
