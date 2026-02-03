<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\TaskController;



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

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('clients', ClientController::class);
});

Route::get('/', function () {
    return view('auth.custom-login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::resource('deals', DealController::class);
    Route::resource('tasks', TaskController::class); // ou avec show si tu veux

    // Optionnel : page de profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::view('/stats', 'stats')->name('stats');
});

Route::middleware(['auth'])->group(function () {
    // ... dashboard + clients + autres ...

    Route::post('/clients/{client}/notes', [NoteController::class, 'store'])
        ->name('clients.notes.store');
});


Route::middleware(['auth'])->group(function () {
    // ...

    Route::resource('deals', DealController::class);
});

Route::resource('tasks', TaskController::class)->except(['show']);
