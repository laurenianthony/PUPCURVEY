<?php

use App\Http\Controllers\ResponseController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfessorDashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// Public route for the landing page.
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes requiring authentication but no specific role.
Route::middleware(['auth'])->group(function () {
    // Notification management.
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    // Survey deletion.
    Route::delete('/surveys/{survey}', [SurveyController::class, 'destroy'])
        ->name('surveys.destroy');

    // Account settings.
    Route::get('/settings', [SettingsController::class, 'edit'])
        ->name('settings.edit');
    Route::post('/settings/send-reset-link', [SettingsController::class, 'sendResetLink'])
        ->name('settings.send-reset-link');

    // Account verification pending screen.
    Route::get('/verification-pending', function (\Illuminate\Http\Request $request) {
        // Redirect active users away from the pending screen.
        if ($request->user()->status !== 'pending') {
            return redirect()->route('dashboard');
        }

        // Render the pending view and prevent caching.
        return response()->view('auth.pending', ['checked' => $request->boolean('check')])
            ->header('Cache-Control', 'no-store');
    })->middleware('active.student')->name('verification.pending');
});

// Routes for active students (no create abilities).
Route::middleware(['auth', 'active.student'])->group(function () {
    // Redirect the main dashboard to the survey feed.
    Route::get('/dashboard', fn() => redirect()->route('surveys.index'))
        ->name('dashboard');

    // Survey feed and answering.
    Route::get('/surveys', [SurveyController::class, 'index'])
        ->name('surveys.index');
    Route::get('/surveys/{survey}/edit', [SurveyController::class, 'edit'])
        ->name('surveys.edit');
    Route::get('/s/{survey}', [SurveyController::class, 'show'])
        ->name('surveys.show');
    Route::post('/surveys/{survey}/responses', [ResponseController::class, 'store'])
        ->name('responses.store');

    // Inbox and survey management.
    Route::get('/inbox', [InboxController::class, 'index'])
        ->name('inbox.index');
    Route::get('/inbox/my-surveys', [InboxController::class, 'index'])
        ->name('inbox.my-surveys');
    Route::patch('/surveys/{survey}', [SurveyController::class, 'update'])
        ->name('surveys.update');
    Route::patch('/surveys/{survey}/toggle-close', [SurveyController::class, 'toggleClose'])
        ->name('surveys.toggle-close');

    // Survey results and export.
    Route::get('/surveys/{survey}/results', [ResponseController::class, 'results'])
        ->name('surveys.results');
    Route::get('/surveys/{survey}/export-csv', [ResponseController::class, 'exportCsv'])
        ->name('surveys.export-csv');

    // Wallet view.
    Route::get('/inbox/wallet', [WalletController::class, 'index'])
        ->name('inbox.wallet');
});

// Routes for students with create abilities (restricted users are blocked here).
Route::middleware(['auth', 'active.student:create'])->group(function () {
    Route::get('/surveys/create', [SurveyController::class, 'create'])
        ->name('surveys.create');
    Route::post('/surveys', [SurveyController::class, 'store'])
        ->name('surveys.store');
    Route::post('/inbox/wallet/redeem', [WalletController::class, 'redeem'])
        ->name('wallet.redeem');
});

// Routes specific to professors.
Route::middleware(['auth', 'professor'])->prefix('professor')->name('professor.')->group(function () {
    Route::get('/dashboard', [ProfessorDashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/surveys', [ProfessorDashboardController::class, 'surveys'])
        ->name('surveys.index');
    Route::get('/surveys/{survey}', [ProfessorDashboardController::class, 'showSurvey'])
        ->name('surveys.show');
    Route::post('/redemptions/{transaction}/verify', [ProfessorDashboardController::class, 'verify'])
        ->name('redemptions.verify');
});

require __DIR__ . '/auth.php';
