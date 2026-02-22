<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.role');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::middleware('auth')->group(function () {
    
    Route::get('/anime/{anime}', [AnimeController::class, 'showPublic'])
    ->name('anime.show')
    ->middleware('auth');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/catalog', [AnimeController::class, 'catalog'])
    ->middleware('auth')
    ->name('catalog');
    
    Route::view('/schedule', 'schedule')->name('schedule');
    Route::view('/history', 'history')->name('history');

});

Route::resource('animes', AnimeController::class)
    ->middleware(['auth', 'admin']);

require __DIR__.'/auth.php';