<?php

use App\Http\Controllers\AuthController;
use App\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            UserRole::Admin => redirect()->route('admin.dashboard'),
            UserRole::Mahasiswa => redirect()->route('mahasiswa.dashboard'),
        };
    }

    return redirect()->route('login');
})->name('home');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.attempt');
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });

    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/peminjaman/create', function () {
            return view('mahasiswa.peminjaman-form');
        })->name('peminjaman.create');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
