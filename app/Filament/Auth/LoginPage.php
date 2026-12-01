<?php

namespace App\Filament\Auth;

use Filament\Forms\Components\Component;
use Filament\Pages\Auth\Login;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class LoginPage extends Login
{
    // Disable browser autofill without changing the built in login form.
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->autocomplete(false);
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->autocomplete('new-password')
            ->hint(null);
    }

    protected function getRememberFormComponent(): Component
    {
        $forgotPasswordLink = Blade::render(
            '<x-filament::link class="admin-forgot-link" :href="filament()->getRequestPasswordResetUrl()">{{ __(\'filament-panels::pages/auth/login.actions.request_password_reset.label\') }}</x-filament::link>',
        );

        return parent::getRememberFormComponent()
            ->hint(new HtmlString($forgotPasswordLink));
    }
}
