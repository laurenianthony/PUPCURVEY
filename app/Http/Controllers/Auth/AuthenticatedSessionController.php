<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $user = $request->user();
        $hasLastLoginAt = Schema::hasColumn('users', 'last_login_at');
        $message = $hasLastLoginAt && $user->last_login_at
            ? 'Welcome back, '.$user->name.'! Good to see you again.'
            : 'Welcome, '.$user->name.'!';

        if ($hasLastLoginAt) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        if ($user->role === 'professor') {
            return redirect()->route('professor.dashboard')
                ->with('success', $message);
        }

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('success', $message);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Show logout feedback after returning to the public page.
        return redirect('/')->with('error', 'You have signed out.');
    }
}
