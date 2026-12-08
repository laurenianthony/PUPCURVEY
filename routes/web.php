<?php

use App\Http\Controllers\ResponseController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfessorDashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::delete('/surveys/{survey}', [SurveyController::class, 'destroy'])
        ->name('surveys.destroy');

    Route::get('/settings', [SettingsController::class, 'edit'])
        ->name('settings.edit');
    Route::post('/settings/send-reset-link', [SettingsController::class, 'sendResetLink'])
        ->name('settings.send-reset-link');

    Route::get('/verification-pending', function (\Illuminate\Http\Request $request) {
        if ($request->user()->status !== 'pending') {
            return redirect()->route('dashboard');
        }

        return response()->view('auth.pending', ['checked' => $request->boolean('check')])
            ->header('Cache-Control', 'no-store');
    })->middleware('active.student')->name('verification.pending');
});

Route::middleware(['auth', 'active.student'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('surveys.index'))
        ->name('dashboard');

    Route::get('/surveys', [SurveyController::class, 'index'])
        ->name('surveys.index');
    Route::get('/surveys/{survey}/edit', [SurveyController::class, 'edit'])
        ->name('surveys.edit');
    Route::get('/s/{survey}', [SurveyController::class, 'show'])
        ->name('surveys.show');
    Route::post('/surveys/{survey}/responses', [ResponseController::class, 'store'])
        ->name('responses.store');
    Route::get('/inbox', [InboxController::class, 'index'])
        ->name('inbox.index');
    Route::get('/inbox/my-surveys', [InboxController::class, 'index'])
        ->name('inbox.my-surveys');
    Route::patch('/surveys/{survey}', [SurveyController::class, 'update'])
        ->name('surveys.update');
    Route::patch('/surveys/{survey}/toggle-close', [SurveyController::class, 'toggleClose'])
        ->name('surveys.toggle-close');
    Route::get('/surveys/{survey}/results', [ResponseController::class, 'results'])
        ->name('surveys.results');
    Route::get('/surveys/{survey}/export-csv', [ResponseController::class, 'exportCsv'])
        ->name('surveys.export-csv');
    Route::get('/inbox/wallet', [WalletController::class, 'index'])
        ->name('inbox.wallet');
});

Route::middleware(['auth', 'active.student:create'])->group(function () {
    Route::get('/surveys/create', [SurveyController::class, 'create'])
        ->name('surveys.create');
    Route::post('/surveys', [SurveyController::class, 'store'])
        ->name('surveys.store');
    Route::post('/inbox/wallet/redeem', [WalletController::class, 'redeem'])
        ->name('wallet.redeem');
});

Route::middleware(['auth', 'professor'])->prefix('professor')->name('professor.')->group(function () {
    Route::get('/dashboard', [ProfessorDashboardController::class, 'index'])
        ->name('dashboard');
    Route::post('/redemptions/{transaction}/verify', [ProfessorDashboardController::class, 'verify'])
        ->name('redemptions.verify');
});

require __DIR__.'/auth.php';
