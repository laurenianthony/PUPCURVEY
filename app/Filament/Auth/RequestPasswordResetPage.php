<?php

namespace App\Filament\Auth;

use Filament\Pages\Auth\PasswordReset\RequestPasswordReset;

class RequestPasswordResetPage extends RequestPasswordReset
{
    // Assign a custom Blade view to override the default layout for the password reset request page.
    protected static string $view = 'filament.auth.request-password-reset';
}
