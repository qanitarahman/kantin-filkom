<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Penjual\MenuController;
use App\Http\Middleware\EnsurePeran;
use App\Models\Akun;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login dan peran
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return redirect()->route(
        Auth::user()->peran === Akun::PERAN_PENJUAL ? 'penjual.dashboard' : 'mahasiswa.dashboard'
    );
});

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    // Nama 'login' dipakai Laravel untuk mengarahkan tamu yang belum login
    Route::get('/login', fn () => redirect()->route('login.mahasiswa'))->name('login');

    Route::get('/login/mahasiswa', [LoginController::class, 'tampilFormMahasiswa'])->name('login.mahasiswa');
    Route::post('/login/mahasiswa', [LoginController::class, 'loginMahasiswa']);

    Route::get('/login/penjual', [LoginController::class, 'tampilFormPenjual'])->name('login.penjual');
    Route::post('/login/penjual', [LoginController::class, 'loginPenjual']);

    Route::get('/daftar/mahasiswa', [RegisterController::class, 'tampilFormMahasiswa'])->name('daftar.mahasiswa');
    Route::post('/daftar/mahasiswa', [RegisterController::class, 'simpanMahasiswa']);

    Route::get('/daftar/penjual', [RegisterController::class, 'tampilFormPenjual'])->name('daftar.penjual');
    Route::post('/daftar/penjual', [RegisterController::class, 'simpanPenjual']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Area Mahasiswa
Route::middleware(['auth', EnsurePeran::class . ':' . Akun::PERAN_MAHASISWA])
    ->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
    });

// Area Penjual Kantin
Route::middleware(['auth', EnsurePeran::class . ':' . Akun::PERAN_PENJUAL])
    ->prefix('penjual')->name('penjual.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'penjual'])->name('dashboard');

        // Kelola menu (UI-09): satu halaman, tiga tombol Tambah / Ubah / Hapus
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
        Route::post('/menu/{idMenu}/ubah', [MenuController::class, 'update'])->whereNumber('idMenu')->name('menu.update');
        Route::post('/menu/{idMenu}/hapus', [MenuController::class, 'destroy'])->whereNumber('idMenu')->name('menu.destroy');
    });
