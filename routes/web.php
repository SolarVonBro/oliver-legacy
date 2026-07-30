<?php

use App\Http\Controllers\EditorUploadController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorldController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/worlds/create', [WorldController::class, 'create'])->name('worlds.create');
    Route::post('/worlds', [WorldController::class, 'store'])->name('worlds.store');

    Route::get('/media/{media}', [MediaController::class, 'show'])->name('media.show');
    Route::post('/editor/uploads', [EditorUploadController::class, 'store'])->name('editor.uploads.store');
});

require __DIR__.'/auth.php';
