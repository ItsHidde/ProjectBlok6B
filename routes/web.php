<?php

use App\Http\Controllers\Settings;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('settings/profile', [Settings\ProfileController::class, 'edit'])->name('settings.profile.edit');
    Route::put('settings/profile', [Settings\ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [Settings\ProfileController::class, 'destroy'])->name('settings.profile.destroy');
    Route::get('settings/password', [Settings\PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('settings/password', [Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('settings/appearance', [Settings\AppearanceController::class, 'edit'])->name('settings.appearance.edit');
    
    Route::get('/movies/create', [App\Http\Controllers\MovieController::class, 'create'])->name('movies.create');
    Route::post('/movies', [App\Http\Controllers\MovieController::class, 'store'])->name('movies.store');
    Route::get('/moves/edit/{movie}', [App\Http\Controllers\MovieController::class, 'edit'])->name('movies.edit');
    Route::put('/movies/{movie}', [App\Http\Controllers\MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{movie}', [App\Http\Controllers\MovieController::class, 'destroy'])->name('movies.destroy');

    Route::get('/screenings/create', [App\Http\Controllers\ScreeningController::class, 'create'])->name('screenings.create');
    Route::post('/screenings', [App\Http\Controllers\ScreeningController::class, 'store'])->name('screenings.store');
    Route::get('/screenings/edit/{screening}', [App\Http\Controllers\ScreeningController::class, 'edit'])->name('screenings.edit');
    Route::put('/screenings/{screening}', [App\Http\Controllers\ScreeningController::class, 'update'])->name('screenings.update');
    Route::delete('/screenings/{screening}', [App\Http\Controllers\ScreeningController::class, 'destroy'])->name('screenings.destroy');
});


require __DIR__.'/auth.php';


Route::get('/movies', [App\Http\Controllers\MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [App\Http\Controllers\MovieController::class, 'show'])->name('movies.show');

Route::get('/screenings', [App\Http\Controllers\ScreeningController::class, 'index'])->name('screenings.index');
Route::get('/screenings/{screening}', [App\Http\Controllers\ScreeningController::class, 'show'])->name('screenings.show');