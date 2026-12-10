<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        // Render the settings page, passing the authenticated user's details.
        return view('settings.edit', ['user' => $request->user()]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        // Get the authenticated user's email address.
        $email = $request->user()->email;

        // Request a password reset link for the user's email using the password broker.
        $status = Password::sendResetLink(['email' => $email]);

        // If the link was sent successfully, redirect back with a success message.
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Password reset link sent to ' . $email);
        }

        // Otherwise, redirect back with a generic error message.
        return back()->with('error', 'Unable to send reset link right now. Please try again.');
    }
}
