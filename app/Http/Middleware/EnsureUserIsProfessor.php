<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsProfessor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Retrieve the currently authenticated user.
        $user = $request->user();

        // Redirect unauthenticated users to the login page.
        if (! $user) {
            return redirect()->route('login');
        }

        // Deny access unless the user has the professor role and an associated professor record.
        abort_unless(
            $user->role === 'professor'
                && $user->professor()->exists(),
            403,
        );

        // Proceed with the request if the user is a valid professor.
        return $next($request);
    }
}
