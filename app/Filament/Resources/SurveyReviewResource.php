<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SurveyReviewResource\Pages\ListSurveyReviews;
use App\Models\Survey;
use App\Notifications\SurveyStatusNotification;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SurveyReviewResource extends Resource
{
    // Bind this resource to the Survey model.
    protected static ?string $model = Survey::class;

    // Set the icon shown in the admin sidebar.
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    // Set the label displayed in the admin sidebar.
    protected static ?string $navigationLabel = 'Survey Management';

    // Group this resource under Survey Moderation in the sidebar.
    protected static ?string $navigationGroup = 'Survey Moderation';

    // Sort order within the navigation group.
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
                TextColumn::make('title')
                    ->searchable()
                    ->wrap(),
                // Display the survey status as a formatted, color-coded badge.
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => ucwords(str_replace('_', ' ', $state)))
                    ->colors([
                        'warning' => 'pending_review',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                TextColumn::make('creator.name')
                    ->label('Author')
                    ->searchable()
                    ->description(fn(Survey $record): ?string => $record->creator?->student_id),
                TextColumn::make('target_programs')
                    ->badge()
                    ->label('Programs'),
                TextColumn::make('target_year_levels')
                    ->badge()
                    ->label('Year Levels'),
                TextColumn::make('responses_count')
                    ->label('Responses')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->label('Submitted'),
            ])
            ->actions([
                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Preview survey')
                    ->color('gray')
                    // Only show the preview action for surveys awaiting review.
                    ->visible(fn(Survey $record): bool => $record->status === 'pending_review')
                    ->modalHeading(fn(Survey $record): string => $record->title)
                    ->modalContent(fn(Survey $record) => view('filament.survey-preview', [
                        'survey' => $record,
                    ]))
                    ->modalSubmitAction(false),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Approve survey')
                    ->color('success')
                    // Only allow approval for surveys awaiting review.
                    ->visible(fn(Survey $record): bool => $record->status === 'pending_review')
                    ->requiresConfirmation()
                    ->action(function (Survey $record): void {
                        $record->update([
                            'status' => 'approved',
                            'rejection_reason' => null,
                        ]);

                        // Notify the survey creator that their submission was approved.
                        $record->creator?->notify(new SurveyStatusNotification(
                            title: 'Survey approved',
                            message: "Your survey '{$record->title}' has been approved and published.",
                            type: 'survey_status',
                            url: route('inbox.my-surveys', absolute: false),
                        ));
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->iconButton()
                    ->tooltip('Reject survey')
                    ->color('danger')
                    // Only allow rejection for surveys awaiting review.
                    ->visible(fn(Survey $record): bool => $record->status === 'pending_review')
                    ->form([
                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->action(function (Survey $record, array $data): void {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_reason' => $data['rejection_reason'],
                        ]);

                        // Notify the survey creator with the reason for rejection.
                        $record->creator?->notify(new SurveyStatusNotification(
                            title: 'Survey rejected',
                            message: "Your survey '{$record->title}' was rejected. Reason: {$data['rejection_reason']}",
                            type: 'survey_status',
                            url: route('inbox.my-surveys', absolute: false),
                        ));
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending_review' => 'Pending review',
                    'approved' => 'Published',
                    'rejected' => 'Rejected',
                ]),
            ]);
    }

    // Filter out demo surveys and eager-load the creator and response count.
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('creator')
            ->withCount('responses')
            ->whereRaw('is_demo IS FALSE')
            ->latest();
    }

    // Prevent admins from creating surveys directly from this resource.
    public static function canCreate(): bool
    {
        return false;
    }

    // Display the count of non-demo surveys pending review as a sidebar badge.
    public static function getNavigationBadge(): ?string
    {
        $pendingCount = Survey::where('status', 'pending_review')
            ->whereRaw('is_demo IS FALSE')
            ->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    // Register the only page available for this resource.
    public static function getPages(): array
    {
        return [
            'index' => ListSurveyReviews::route('/'),
        ];
    }
}
