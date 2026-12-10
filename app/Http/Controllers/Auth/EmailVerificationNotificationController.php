<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        // Redirect already verified users away from the verification prompt.
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Trigger the email verification notification for the current user.
        $request->user()->sendEmailVerificationNotification();

        // Return to the previous page with a status message confirming the email was sent.
        return back()->with('status', 'verification-link-sent');
    }
}
