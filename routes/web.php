<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MatchController; // Admin kelola pertandingan
use App\Http\Controllers\EventController;        // Admin kelola event
use App\Http\Middleware\IsAdmin;

// ----------------------
// Halaman Awal Publik
// ----------------------
Route::get('/', function () {
    return view('welcome'); // Halaman publik non-login
});

// ----------------------
// Dashboard (Setelah Login)
// ----------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ----------------------
// ROUTE UNTUK USER LOGIN
// ----------------------
Route::middleware(['auth'])->group(function () {
    // Manajemen profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ----------------------
    // ADMIN SECTION
    // ----------------------
    Route::middleware([IsAdmin::class])->prefix('admin')->group(function () {
        // CRUD Pertandingan
        Route::resource('matches', MatchController::class);

        // CRUD Event
        Route::resource('events', EventController::class);
    });
});

require __DIR__.'/auth.php';
