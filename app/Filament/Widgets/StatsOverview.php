<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PendingUserResource;
use App\Filament\Resources\SurveyReviewResource;
use App\Models\Survey;
use App\Models\Response;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            // Count approved surveys, excluding demo data.
            Stat::make(
                'Published Surveys',
                Survey::where('status', 'approved')->whereRaw('is_demo IS FALSE')->count(),
            )
                ->description('Approved research surveys, excluding samples')
                ->icon('heroicon-o-document-text')
                ->color('primary')
                // Link directly to the survey review list with the approved filter applied.
                ->url(SurveyReviewResource::getUrl(parameters: [
                    'tableFilters' => ['status' => ['value' => 'approved']],
                ])),
            // Count total responses tied to non-demo surveys.
            Stat::make(
                'Survey Responses',
                Response::whereHas('survey', fn($query) => $query->whereRaw('is_demo IS FALSE'))->count(),
            )
                ->description('Responses to non-sample surveys')
                ->icon('heroicon-o-chart-bar')
                ->color('success')
                ->url(SurveyReviewResource::getUrl()),
            // Count pending student verifications, excluding demo accounts.
            Stat::make(
                'Pending Verifications',
                User::where('status', 'pending')->whereIn('role', ['user', 'student'])->whereRaw('is_demo IS FALSE')->count(),
            )
                ->description('Student IDs awaiting review')
                ->icon('heroicon-o-identification')
                ->color('warning')
                ->url(PendingUserResource::getUrl()),
            // Count surveys awaiting admin review, excluding demo data.
            Stat::make(
                'Pending Surveys',
                Survey::where('status', 'pending_review')->whereRaw('is_demo IS FALSE')->count(),
            )
                ->description('Awaiting review before publication')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('info')
                // Link directly to the survey review list with the pending filter applied.
                ->url(SurveyReviewResource::getUrl(parameters: [
                    'tableFilters' => ['status' => ['value' => 'pending_review']],
                ])),
        ];
    }
}
