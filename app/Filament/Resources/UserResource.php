<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use App\Models\WalletTransaction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserResource extends Resource
{
    // Bind this resource to the User model.
    protected static ?string $model = User::class;

    // Set the icon shown in the admin sidebar.
    protected static ?string $navigationIcon = 'heroicon-o-users';

    // Set the label displayed in the admin sidebar.
    protected static ?string $navigationLabel = 'All Users';

    // Group this resource under User Management in the sidebar.
    protected static ?string $navigationGroup = 'User Management';

    // Sort order within the navigation group.
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('student_id')
                ->label('User ID')
                ->nullable()
                ->unique(ignoreRecord: true),
            TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            Select::make('program')
                ->options([
                    'BSIT' => 'BSIT',
                    'BTLED' => 'BTLED',
                    'BSENT' => 'BSENT',
                    'ADMIN' => 'ADMIN',
                ])
                ->required(),
            Select::make('year_level')
                ->options([
                    1 => '1',
                    2 => '2',
                    3 => '3',
                    4 => '4',
                ])
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Display student ID for students, or a generated formatted ID for staff.
                TextColumn::make('student_id')
                    ->label('User ID')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->getStateUsing(function (User $record): string {
                        if ($record->role === 'user' && filled($record->student_id)) {
                            return $record->student_id;
                        }
                        if ($record->role === 'professor') {
                            return 'PROF-' . str_pad((string) $record->id, 5, '0', STR_PAD_LEFT);
                        }
                        if ($record->role === 'admin') {
                            return 'ADM-' . str_pad((string) $record->id, 5, '0', STR_PAD_LEFT);
                        }
                        return '—';
                    }),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                // Color-coded badges for distinct program recognition.
                TextColumn::make('program')
                    ->badge()
                    ->sortable()
                    ->color(fn(string $program): string => match ($program) {
                        'BTLED' => 'warning',
                        'BSENT' => 'success',
                        'BSIT' => 'info',
                        default => 'gray',
                    }),

                // Year level applies only to students.
                TextColumn::make('year_level')
                    ->label('Year')
                    ->sortable()
                    ->getStateUsing(function (User $record): ?string {
                        if ($record->role !== 'user') {
                            return null;
                        }
                        return (string) $record->year_level;
                    }),

                // Role column formatted with proper capitalization and colors.
                TextColumn::make('role')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(fn(string $state): string => str($state)->headline())
                    ->color(fn(string $role): string => match ($role) {
                        'user' => 'gray',
                        'professor' => 'info',
                        'admin' => 'danger',
                        'super_admin' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->sortable()
                    ->colors([
                        'success' => 'active',
                        'warning' => 'restricted',
                        'danger' => 'banned',
                    ]),

                // Point balances are only relevant for student accounts.
                TextColumn::make('wallet_balance')
                    ->label('Points')
                    ->sortable()
                    ->getStateUsing(function (User $record): ?string {
                        if ($record->role !== 'user') {
                            return null;
                        }
                        return number_format($record->wallet_balance);
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'active' => 'Active',
                    'restricted' => 'Restricted',
                    'banned' => 'Banned',
                ]),
                SelectFilter::make('program')->options([
                    'BSIT' => 'BSIT',
                    'BTLED' => 'BTLED',
                    'BSENT' => 'BSENT',
                ]),
                SelectFilter::make('role')->options([
                    'user' => 'Student',
                    'professor' => 'Professor',
                    'admin' => 'Admin',
                ]),
            ])
            ->actions([
                // Consolidate secondary actions into a dropdown menu to reduce visual clutter.
                ActionGroup::make([
                    Action::make('changeStatus')
                        ->label('Set Status')
                        ->icon('heroicon-o-shield-exclamation')
                        ->tooltip('Change user status')
                        ->color('warning')
                        // Use Auth facade directly. Check if the user is authenticated before checking permissions.
                        ->visible(function (User $record): bool {
                            /** @var User|null $authUser */
                            $authUser = Auth::user();

                            return $authUser?->can('update', $record) ?? false;
                        })
                        ->form([
                            Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'restricted' => 'Restricted',
                                    'banned' => 'Banned',
                                ])
                                ->default(fn(User $record): string => $record->status)
                                ->required(),
                        ])
                        ->action(function (User $record, array $data): void {
                            $record->update(['status' => $data['status']]);
                            Notification::make()->title('User status updated.')->success()->send();
                        }),

                    Action::make('adjustPoints')
                        ->label('Modify Points')
                        ->icon('heroicon-o-currency-dollar')
                        ->tooltip('Adjust wallet points')
                        ->color('info')
                        // Use Auth facade directly. Check if the user is authenticated before checking permissions.
                        ->visible(function (User $record): bool {
                            /** @var User|null $authUser */
                            $authUser = Auth::user();

                            return $authUser?->can('update', $record) ?? false;
                        })
                        ->form([
                            TextInput::make('amount')
                                ->numeric()
                                ->integer()
                                ->required()
                                ->notIn([0])
                                ->helperText('Use positive numbers to add points or negative numbers to deduct.'),
                            TextInput::make('description')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->action(function (User $record, array $data): void {
                            // Wrap the point adjustment in a database transaction to prevent race conditions.
                            DB::transaction(function () use ($record, $data): void {
                                $lockedUser = User::whereKey($record->getKey())->lockForUpdate()->firstOrFail();
                                $requestedAmount = (int) $data['amount'];
                                $startingBalance = (int) $lockedUser->wallet_balance;
                                $endingBalance = max(0, $startingBalance + $requestedAmount);
                                $actualAdjustment = $endingBalance - $startingBalance;

                                $lockedUser->update(['wallet_balance' => $endingBalance]);

                                WalletTransaction::create([
                                    'user_id' => $lockedUser->id,
                                    'professor_id' => null,
                                    'type' => 'admin_adjustment',
                                    'amount' => $actualAdjustment,
                                    'description' => $data['description'],
                                ]);
                            });

                            Notification::make()->title('Wallet points adjusted.')->success()->send();
                        }),

                    Action::make('toggleAdmin')
                        ->label(fn(User $record): string => $record->role === 'admin' ? 'Demote to Student' : 'Promote to Admin')
                        ->icon('heroicon-o-key')
                        ->color('primary')
                        ->requiresConfirmation()
                        // Use Auth facade directly. Check if the user is authenticated before checking permissions.
                        ->visible(function (User $record): bool {
                            /** @var User|null $authUser */
                            $authUser = Auth::user();

                            return $authUser?->can('promoteOrDemote', $record) ?? false;
                        })
                        ->action(function (User $record): void {
                            $newRole = $record->role === 'admin' ? 'user' : 'admin';
                            $record->update(['role' => $newRole]);
                            Notification::make()->title($newRole === 'admin' ? 'User promoted to admin.' : 'Admin demoted to student.')->success()->send();
                        }),
                ])
                    ->label('Manage')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->color('gray')
                    ->button(),
            ]);
    }

    // Exclude super admins and pending registrations from this resource.
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', '!=', 'super_admin')
            ->where('status', '!=', 'pending')
            ->latest();
    }

    // Prevent admins from creating users directly from this resource.
    public static function canCreate(): bool
    {
        return false;
    }

    // Register the available pages for this resource.
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
