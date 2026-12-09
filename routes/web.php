
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// HALAMAN LOGIN (GET)
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

// PROSES LOGIN (POST)
Route::post('/login', [AuthController::class, 'login'])
    ->name('proses_login');

// HALAMAN YANG HARUS LOGIN
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
