<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Render the profile edit view with the authenticated user's data.
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Fill the user model with the validated profile data.
        $request->user()->fill($request->validated());

        // Reset email verification if the email address has changed.
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Persist the updated user details to the database.
        $request->user()->save();

        // Redirect back to the profile edit page with a success status.
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validate the user's password using a dedicated error bag before deletion.
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Log the user out before deleting their account.
        Auth::logout();

        // Permanently delete the user record from the database.
        $user->delete();

        // Invalidate the session and regenerate the CSRF token for security.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect the user to the homepage.
        return Redirect::to('/');
    }
}
