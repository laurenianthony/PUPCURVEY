<?php

namespace App\Providers\Filament;

use App\Filament\Auth\LoginPage;
use App\Filament\Auth\RequestPasswordResetPage;
use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            // Set this as the default Filament panel and define its identifier and URL path.
            ->default()
            ->id('admin')
            ->path('admin')
            // Configure the panel branding, favicon, logo, and logo height.
            ->brandName('PUPCurvey Admin')
            ->favicon(asset('pupcurvey-mark.png'))
            ->brandLogo(fn() => view('filament.brand'))
            ->brandLogoHeight('2.75rem')
            // Register custom views into Filament's render hooks for styling and layout adjustments.
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn() => view('filament.admin-styles'))
            ->renderHook(PanelsRenderHook::TOPBAR_START, fn() => view('filament.mobile-brand'))
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn() => view('filament.back-to-home'))
            // Enable database notifications and poll for new ones every 15 seconds.
            ->databaseNotifications()
            ->databaseNotificationsPolling('15s')
            // Swap in the custom login and password reset pages.
            ->login(LoginPage::class)
            ->passwordReset(RequestPasswordResetPage::class)
            // Apply the PUP maroon and gold color theme.
            ->colors([
                'primary' => Color::hex('#800000'),
                'warning' => Color::hex('#D4AF37'),
            ])
            // Define the order of the sidebar navigation groups.
            ->navigationGroups([
                'User Management',
                'Survey Moderation',
                'Wallet & Rewards',
            ])
            // Auto-discover resources, pages, and widgets within the Filament directory.
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            // Register the standard web middleware stack required for sessions, cookies, and CSRF.
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            // Apply authentication middleware to protect the panel.
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
