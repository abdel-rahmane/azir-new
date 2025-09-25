<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
// ==========================
// ROUTES ADMIN DASHBOARD
// ==========================
Route::prefix('admin')->group(function () {
    // Page principale du tableau de bord
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Exemple : gestion des utilisateurs
    Route::get('/users', function () {
        return view('admin.users');
    })->name('admin.users');

    // Exemple : gestion des annonces
    Route::get('/annonces', function () {
        return view('admin.annonces');
    })->name('admin.annonces');
});
