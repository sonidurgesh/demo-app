<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\MinerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/audits', [AuditController::class, 'index'])
            ->name('audits.index');

        Route::get('/audits/{id}', [AuditController::class, 'show'])
            ->name('audits.show');

    });

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2FA
    Route::get('/security/two-factor', function () {
        return view('auth.two-factor-settings');
    })->name('security.two-factor');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])
        ->name('profile.photo.remove');

    Route::get('/profile/photo', [ProfileController::class, 'showPhoto'])
        ->name('profile.photo');

    // Minors
    Route::resource('miners', MinerController::class)
        ->middlewareFor(['store', 'update'], 'throttle:pool-update');

});
