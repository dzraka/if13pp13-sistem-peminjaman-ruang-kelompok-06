<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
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
        Route::put('/bookings/{booking}/status', [BookingController::class, 'update'])->name('bookings.status');
        Route::get('/ruangan', [RoomController::class, 'index'])->name('ruangan.index');
        Route::get('/ruangan/{room}', [RoomController::class, 'roomDetail'])->name('ruangan.detail');
        Route::get('/ruangan/{room}/availability', [RoomController::class, 'availability'])->name('ruangan.availability');
    });

    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/peminjaman', [BookingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BookingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BookingController::class, 'store'])->name('peminjaman.store');
        Route::put('/peminjaman/{booking}', [BookingController::class, 'update'])->name('peminjaman.update');
        Route::delete('/peminjaman/{booking}', [BookingController::class, 'destroy'])->name('peminjaman.destroy');
        Route::get('/ruangan', [RoomController::class, 'index'])->name('ruangan.index');
        Route::get('/ruangan/{room}', [RoomController::class, 'roomDetail'])->name('ruangan.detail');
        Route::get('/ruangan/{room}/availability', [RoomController::class, 'availability'])->name('ruangan.availability');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
