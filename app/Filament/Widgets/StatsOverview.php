<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PendingUserResource;
use App\Filament\Resources\SurveyReviewResource;
use App\Models\Survey;
use App\Models\User;
use App\Models\WalletTransaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Pending Verifications',
                User::where('status', 'pending')->where('role', 'user')->count(),
            )
                ->description('Student IDs awaiting review')
                ->icon('heroicon-o-identification')
                ->color('warning')
                ->url(PendingUserResource::getUrl()),
            Stat::make(
                'Pending Surveys',
                Survey::where('status', 'pending_review')->count(),
            )
                ->description('Awaiting review before publication')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('info')
                ->url(SurveyReviewResource::getUrl()),
            Stat::make(
                'Approved Student Accounts',
                User::where('role', 'user')->whereIn('status', ['active', 'restricted'])->count(),
            )
                ->description('Includes active and restricted accounts')
                ->icon('heroicon-o-users')
                ->color('success'),
            Stat::make(
                'Points Redeemed',
                abs((int) WalletTransaction::where('type', 'prof_redemption')->sum('amount')),
            )
                ->description('All recorded professor redemptions')
                ->icon('heroicon-o-academic-cap')
                ->color('primary'),
        ];
    }
}
