<?php

use App\Http\Controllers\AuthController;
use App\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $role = is_object(Auth::user()->role) && isset(Auth::user()->role->value) 
            ? Auth::user()->role->value 
            : (string) Auth::user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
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
            return view('admin.dashboard');
        })->name('dashboard');
    });

    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/riwayat', [DashboardController::class, 'studentPage'])
            ->defaults('page', 'history')
            ->name('riwayat');
        Route::get('/notifikasi', [DashboardController::class, 'studentPage'])
            ->defaults('page', 'notifications')
            ->name('notifikasi');

        Route::get('/peminjaman', [BookingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [DashboardController::class, 'studentPage'])
            ->defaults('page', 'booking')
            ->name('peminjaman.create');
        Route::get('/peminjaman/{booking}', [BookingController::class, 'show'])->name('peminjaman.show');
        Route::get('/peminjaman/{booking}/document', [BookingController::class, 'viewDocument'])->name('peminjaman.document');
        Route::post('/peminjaman', [BookingController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{booking}/status-history', [BookingController::class, 'statusHistory'])->name('peminjaman.status-history');
        Route::delete('/peminjaman/{booking}', [BookingController::class, 'destroy'])->name('peminjaman.destroy');
        Route::get('/ruangan', [DashboardController::class, 'studentPage'])
            ->defaults('page', 'rooms')
            ->name('ruangan.index');
        Route::get('/ruangan/{room}/kelas', [DashboardController::class, 'roomClasses'])->name('ruangan.kelas');
        Route::get('/ruangan/{room}', [RoomController::class, 'roomDetail'])->name('ruangan.detail');
        Route::get('/ruangan/{room}/availability', [RoomController::class, 'availability'])->name('ruangan.availability');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
