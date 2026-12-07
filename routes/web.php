<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.attempt');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/bookings/{booking}/document', [BookingController::class, 'downloadDocument'])->name('bookings.document');
    });

    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/peminjaman', [BookingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BookingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BookingController::class, 'store'])->name('peminjaman.store');
        Route::put('/peminjaman/{booking}', [BookingController::class, 'update'])->name('peminjaman.update');
        Route::delete('/peminjaman/{booking}', [BookingController::class, 'destroy'])->name('peminjaman.destroy');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
