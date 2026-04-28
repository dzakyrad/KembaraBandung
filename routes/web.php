<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

//route baru dibawah sini

// MIDDLEWARE ROLE
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
});

Route::middleware(['auth', 'role:PENGELOLA'])->group(function () {
    Route::get('/pengelola', function () {
        return 'Dashboard Pengelola';
    });
});

Route::middleware(['auth', 'role:WISATAWAN'])->group(function () {
    Route::get('/pengunjung', function () {
        return 'Dashboard Wisatawan';
    });
});

//SELECT ROLE & LOGOUT
Route::middleware('auth')->group(function () {
    Route::get('/select-role', [AuthController::class, 'showSelectRole'])->name('select-role');
    Route::post('/select-role', [AuthController::class, 'selectRole']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// REGISTER & LOGIN
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// //test route untuk middleware role
// Route::middleware(['auth', 'role:ADMIN'])->get('/test-admin', function () {
//     return 'WELCOME ADMIN';
// });
