<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        // Render the password confirmation screen.
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the provided password against the currently authenticated user.
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            // Throw a validation error if the password is incorrect.
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        // Store the confirmation timestamp in the session to unlock protected actions.
        $request->session()->put('auth.password_confirmed_at', time());

        // Redirect the user to their intended destination.
        return redirect()->intended(route('dashboard', absolute: false));
    }
}
