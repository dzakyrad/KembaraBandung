<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DestinationController;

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

    Route::resource('destinations', DestinationController::class);

    Route::post('/destinations/evaluate', [DestinationController::class, 'evaluate'])
        ->name('destinations.evaluate');
});

require __DIR__.'/auth.php';

// use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\DestinationController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// //dari sini yang baru
// Route::resource('destinations', DestinationController::class)->middleware('auth');

// Route::post('/destinations', [DestinationController::class, 'store'])->name('destinations.store');
// Route::get('/destinations/create', [DestinationController::class, 'create'])->name('destinations.create');

// Route::post('/destinations/evaluate', [DestinationController::class, 'evaluate'])
//     ->name('destinations.evaluate');

// require __DIR__.'/auth.php';
