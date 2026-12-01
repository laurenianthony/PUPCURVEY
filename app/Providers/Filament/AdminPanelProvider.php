<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Auth\LoginPage;
use App\Filament\Auth\RequestPasswordResetPage;
use App\Filament\Pages\Dashboard;
use Filament\View\PanelsRenderHook;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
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
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('PUPulse Admin')
            ->favicon(asset('pupulse-mark.svg'))
            ->brandLogo(fn () => view('filament.brand'))
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn () => view('filament.admin-styles'))
            ->renderHook(PanelsRenderHook::TOPBAR_START, fn () => view('filament.mobile-brand'))
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn () => view('filament.back-to-home'))
            ->brandLogoHeight('2rem')
            // Keep saved browser credentials from filling the admin sign in form.
            ->login(LoginPage::class)
            ->passwordReset(RequestPasswordResetPage::class)
            ->colors([
                'primary' => Color::hex('#800000'),
                'warning' => Color::hex('#D4AF37'),
            ])
            ->navigationGroups([
                'User Management',
                'Survey Moderation',
                'Wallet & Rewards',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
