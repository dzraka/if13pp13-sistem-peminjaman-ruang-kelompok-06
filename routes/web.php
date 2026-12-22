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

        Route::get('/peminjaman', [BookingController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [BookingController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [BookingController::class, 'store'])->name('peminjaman.store');
        Route::put('/peminjaman/{booking}', [BookingController::class, 'update'])->name('peminjaman.update');
        Route::delete('/peminjaman/{booking}', [BookingController::class, 'destroy'])->name('peminjaman.destroy');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
