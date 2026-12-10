<?php

namespace App\Filament\Auth;

use Filament\Forms\Components\Component;
use Filament\Pages\Auth\Login;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class LoginPage extends Login
{
    // Prevent the browser from auto-filling the email field to enforce manual entry.
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->autocomplete(false);
    }

    // Disable auto-complete for the password field and remove any default hints.
    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->autocomplete('new-password')
            ->hint(null);
    }

    // Inject a custom 'forgot password' link next to the 'remember me' checkbox.
    protected function getRememberFormComponent(): Component
    {
        // Render a Filament link component pointing to the password reset route.
        $forgotPasswordLink = Blade::render(
            '<x-filament::link class="admin-forgot-link" :href="filament()->getRequestPasswordResetUrl()">{{ __(\'filament-panels::pages/auth/login.actions.request_password_reset.label\') }}</x-filament::link>',
        );

        return parent::getRememberFormComponent()
            // Attach the rendered link as an HTML hint to the remember me field.
            ->hint(new HtmlString($forgotPasswordLink));
    }
}
