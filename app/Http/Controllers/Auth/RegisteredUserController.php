<?php

namespace App\Http\Controllers\Auth;

use App\Filament\Resources\PendingUserResource;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminQueueNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Render the registration form.
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate all incoming registration fields, including student ID format and password strength.
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'unique:users,student_id', 'regex:/^\d{4}-\d{5}-CL-\d$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'program' => ['required', 'string', 'in:BSIT,BTLED,BSENT'],
            'year_level' => ['required', 'integer', 'between:1,4'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Create a new user account with a pending status pending admin approval.
        $user = User::create([
            'name' => $request->name,
            'student_id' => strtoupper($request->student_id),
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'program' => $request->program,
            'year_level' => $request->year_level,
            'role' => 'user',
            'status' => 'pending',
            'wallet_balance' => 0,
            'last_login_at' => now(),
        ]);

        // Send a real-time notification to the admin panel queue for verification.
        AdminQueueNotification::send(
            title: 'Student verification awaiting review',
            body: "{$user->name} registered and is waiting for student ID verification.",
            url: PendingUserResource::getUrl(panel: 'admin'),
            actionLabel: 'Review verification',
            icon: 'heroicon-o-identification',
        );

        // Dispatch the Registered event for listeners to handle.
        event(new Registered($user));

        // Log the user in immediately so they can access the pending verification screen.
        Auth::login($user);

        // Welcome new users while their account awaits verification.
        return redirect()->route('verification.pending')
            ->with('success', 'Welcome to PUPCurvey, ' . $user->name . '! Your account is waiting for verification.');
    }
}
