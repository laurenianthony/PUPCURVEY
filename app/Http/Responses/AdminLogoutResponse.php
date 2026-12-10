<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Illuminate\Http\RedirectResponse;

class AdminLogoutResponse implements LogoutResponse
{
    public function toResponse($request): RedirectResponse
    {
        // Redirect the admin to the public homepage with a sign-out notice styled as an error.
        return redirect()->route('home')->with('error', 'You have signed out.');
    }
}
