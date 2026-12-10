<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next, ?string $ability = null): Response
    {
        // Retrieve the currently authenticated user.
        $user = $request->user();

        // Redirect unauthenticated users to the login page.
        if (! $user) {
            return redirect()->route('login');
        }

        // Redirect administrators to the admin panel.
        if (in_array($user->role, ['super_admin', 'admin'])) {
            return redirect('/admin');
        }

        // Deny access to any role other than a standard user or student.
        abort_unless(in_array($user->role, ['user', 'student'], true), 403);

        // Log out and redirect banned users with an error message.
        if ($user->status === 'banned') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been banned.',
            ]);
        }

        // Redirect pending users to the verification screen unless already there.
        if ($user->status === 'pending' && ! $request->routeIs('verification.pending')) {
            return redirect()->route('verification.pending');
        }

        // Block restricted users from performing create actions like surveys or redemptions.
        if ($ability === 'create' && $user->status === 'restricted') {
            return redirect()->back()->with(
                'error',
                'Your account is restricted from creating surveys or redeeming points.',
            );
        }

        // Proceed with the request if all checks pass.
        return $next($request);
    }
}
