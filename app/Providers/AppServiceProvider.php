<?php

namespace App\Providers;

use App\Http\Responses\AdminLogoutResponse;
use App\Models\Survey;
use App\Models\User;
use App\Policies\SurveyPolicy;
use App\Policies\UserPolicy;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        // Bind the custom logout response to handle admin sign-outs.
        $this->app->bind(LogoutResponse::class, AdminLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS asset and route URLs in production (Render SSL termination).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            URL::forceRootUrl((string) config('app.url'));
        }

        // Register the policies for User and Survey models.
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Survey::class, SurveyPolicy::class);

        // Share the authenticated user's wallet balance with the navigation layout.
        View::composer('layouts.navigation', function (ViewInstance $view): void {
            /** @var User|null $user */
            // Use the Auth facade directly to resolve the Intelephense warning.
            $user = Auth::user();

            $view->with('currentWalletBalance', $user?->wallet_balance ?? 0);
        });
    }
}