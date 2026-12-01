<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Illuminate\Http\RedirectResponse;

class AdminLogoutResponse implements LogoutResponse
{
    public function toResponse($request): RedirectResponse
    {
        // Use the error notice style for sign out feedback.
        return redirect()->route('home')->with('error', 'You have signed out.');
    }
}
