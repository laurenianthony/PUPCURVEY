<?php

namespace App\Providers;

use App\Http\Responses\AdminLogoutResponse;
use App\Models\Survey;
use App\Models\User;
use App\Policies\SurveyPolicy;
use App\Policies\UserPolicy;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponse::class, AdminLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Survey::class, SurveyPolicy::class);

        View::composer('layouts.navigation', function (ViewInstance $view): void {
            $user = auth()->user();

            $view->with([
                'unreadNotificationsCount' => $user?->unreadNotifications()->count() ?? 0,
                'currentWalletBalance' => $user?->wallet_balance ?? 0,
            ]);
        });
    }
}
