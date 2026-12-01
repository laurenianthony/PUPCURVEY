<?php

namespace App\Filament\Auth;

use Filament\Pages\Auth\PasswordReset\RequestPasswordReset;

class RequestPasswordResetPage extends RequestPasswordReset
{
    protected static string $view = 'filament.auth.request-password-reset';
}
