<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Penjual\AntreanController;
use App\Http\Controllers\Penjual\MenuController;
use App\Http\Controllers\Penjual\PesananMasukController;
use App\Http\Middleware\EnsurePeran;
use App\Models\Akun;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login dan peran
// (UI-14: penjual yang berhasil login membuka Pesanan Masuk)
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return redirect()->route(
        Auth::user()->peran === Akun::PERAN_PENJUAL ? 'penjual.pesanan.index' : 'mahasiswa.dashboard'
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
        // Pesanan Masuk (UI-02, UC-02)
        Route::get('/pesanan', [PesananMasukController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/daftar', [PesananMasukController::class, 'daftar'])->name('pesanan.daftar');
        Route::post('/pesanan/item/{idItem}/status', [PesananMasukController::class, 'tandaiItem'])->whereNumber('idItem')->name('pesanan.item');
        Route::post('/pesanan/{idPesanan}/terima', [PesananMasukController::class, 'terima'])->whereNumber('idPesanan')->name('pesanan.terima');

        // Antrean (UI-10), Kelola Status (UI-04), Konfirmasi Pengambilan (UI-07)
        Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
        Route::get('/antrean/{idPesanan}', [AntreanController::class, 'kelola'])->whereNumber('idPesanan')->name('antrean.kelola');
        Route::post('/antrean/{idPesanan}/status', [AntreanController::class, 'ubahStatus'])->whereNumber('idPesanan')->name('antrean.status');
        Route::get('/antrean/{idPesanan}/pengambilan', [AntreanController::class, 'pengambilan'])->whereNumber('idPesanan')->name('antrean.pengambilan');
        Route::post('/antrean/{idPesanan}/pembayaran', [AntreanController::class, 'konfirmasiPembayaran'])->whereNumber('idPesanan')->name('antrean.pembayaran');
        Route::post('/antrean/{idPesanan}/ambil', [AntreanController::class, 'konfirmasiPengambilan'])->whereNumber('idPesanan')->name('antrean.ambil');

        // Kelola menu (UI-09)
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
        Route::post('/menu/{idMenu}/ubah', [MenuController::class, 'update'])->whereNumber('idMenu')->name('menu.update');
        Route::post('/menu/{idMenu}/hapus', [MenuController::class, 'destroy'])->whereNumber('idMenu')->name('menu.destroy');
    });
