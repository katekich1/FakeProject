<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama (sementara redirect ke login)
Route::get('/', function () {
    return redirect('/login');
});

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Halaman home (setelah login)
Route::get('/home', function () {
    return view('home');
})->name('home');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
